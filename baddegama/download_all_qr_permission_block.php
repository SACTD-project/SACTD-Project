<?php
/**
 * NVTI Baddegama - Permission Aware QR Download
 *
 * Admin      -> all active equipment
 * Instructor -> only laboratory equipment permitted by equipment_permission.php
 * Admin      -> all laboratory + office/store equipment
 *
 * Generates QR sticker PNG files in the browser and downloads them
 * as one ZIP file. No server-side temporary QR files are required.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);

if (!$isAdmin && !$isInstructor) {
    http_response_code(403);
    exit('403 - QR access is not available for this account.');
}

/*
 * Use the same permission logic used by equipment.php/dashboard.php.
 * This is important: instructors must NOT receive QR codes for equipment
 * outside their permitted laboratories.
 */
$permission = nvti_equipment_list_permission($con);

$permissionJoin   = $permission['join'];
$permissionWhere = $permission['where'];
$params           = $permission['params'];
$bind             = $permission['bind'];

$sql = "
    SELECT DISTINCT
        e.id,
        e.itemno,
        e.description_model,
        e.serial_no,
        e.ib_no,
        e.status,
        e.location,
        e.qty,
        e.office_id,
        l.lab_name,
        l.lab_code,
        o.office_name,
        o.office_code,
        o.office_type,
        t.type_name
    FROM equipment e
    LEFT JOIN labs l
        ON l.id = e.lab_id
    LEFT JOIN offices o
        ON o.id = e.office_id
    INNER JOIN equipment_types t
        ON t.id = e.equipment_type_id
    $permissionJoin
    WHERE $permissionWhere
    ORDER BY e.itemno
";

$stmt = $con->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    exit('Database error while preparing QR equipment list: ' . htmlspecialchars($con->error));
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();

    http_response_code(500);
    exit('Database error while loading QR equipment: ' . htmlspecialchars($error));
}

$result = $stmt->get_result();

$items = [];

while ($row = $result->fetch_assoc()) {

    /*
     * Public equipment QR destination.
     * Keep this consistent with the individual generate_qr.php page.
     */
    $publicUrl =
        'https://nvtibaddegama.site/equipment/index.php?itemno=' .
        urlencode($row['itemno']);

    $items[] = [
        'id'          => (int)$row['id'],
        'itemno'      => (string)$row['itemno'],
        'description' => (string)($row['description_model'] ?? ''),
        'serial'      => (string)($row['serial_no'] ?? ''),
        'ib_no'       => (string)($row['ib_no'] ?? ''),
        'status'      => (string)($row['status'] ?? ''),
        'location'    => (string)($row['location'] ?? ''),
        'lab_name'    => (string)($row['lab_name'] ?? ''),
        'lab_code'    => (string)($row['lab_code'] ?? ''),
        'office_name' => (string)($row['office_name'] ?? ''),
        'office_code' => (string)($row['office_code'] ?? ''),
        'office_type' => (string)($row['office_type'] ?? ''),
        'scope'       => !empty($row['office_id']) ? 'Office / Store' : 'Laboratory',
        'type_name'   => (string)($row['type_name'] ?? ''),
        'url'         => $publicUrl
    ];
}

$stmt->close();

$dashboardUrl = 'dashboard.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>QR Codes | NVTI Baddegama</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    body {
        background:#f1f5f9;
        color:#0f172a;
    }

    .qr-hidden {
        position:fixed;
        left:-100000px;
        top:-100000px;
        width:1px;
        height:1px;
        overflow:hidden;
    }

    .progress-track {
        height:10px;
        background:#e2e8f0;
        border-radius:999px;
        overflow:hidden;
    }

    .progress-bar {
        width:0%;
        height:100%;
        background:#059669;
        transition:width .2s ease;
    }

    @media print {
        .no-print {
            display:none !important;
        }
    }
</style>
</head>

<body class="min-h-screen">

<header class="bg-slate-950 text-white no-print">
    <div class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">
        <div class="font-bold text-lg">
            NVTI Baddegama
            <span class="text-emerald-400">| Equipment</span>
        </div>

        <div class="flex items-center gap-2 text-sm">
            <span class="text-slate-300">
                <?= htmlspecialchars(
                    trim(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? ''))
                    ?: ($staff['staff_id'] ?? 'Staff'),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

            <?php if ($isAdmin): ?>
                <span class="px-2 py-1 rounded-full bg-emerald-600 text-xs font-bold">
                    ADMIN
                </span>
            <?php else: ?>
                <span class="px-2 py-1 rounded-full bg-indigo-600 text-xs font-bold">
                    INSTRUCTOR
                </span>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="max-w-5xl mx-auto px-5 py-8">

    <div class="mb-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-600">
                    Equipment Asset Management
                </div>

                <h1 class="text-3xl font-extrabold text-slate-900 mt-1">
                    QR Codes
                </h1>

                <p class="text-slate-500 mt-1">
                    Generate QR sticker images for equipment permitted for this account.
                </p>
            </div>

            <a href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>"
               class="no-print inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white px-4 py-2.5 rounded-lg font-semibold transition">
                ← Dashboard
            </a>
        </div>
    </div>

    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-emerald-100 flex items-center justify-center text-3xl">
                    🔳
                </div>

                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        Generate Equipment QR Codes
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        <?= count($items) ?> permitted equipment item(s) available.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">

            <?php if ($items): ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <div class="text-xs uppercase font-bold text-slate-400">
                            Equipment
                        </div>
                        <div class="text-2xl font-extrabold text-slate-900 mt-1">
                            <?= count($items) ?>
                        </div>
                    </div>

                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4">
                        <div class="text-xs uppercase font-bold text-emerald-600">
                            Access
                        </div>
                        <div class="text-sm font-bold text-emerald-800 mt-2">
                            <?= $isAdmin ? 'All Equipment' : 'Permitted Equipment Only' ?>
                        </div>
                    </div>

                    <div class="rounded-xl bg-indigo-50 border border-indigo-200 p-4">
                        <div class="text-xs uppercase font-bold text-indigo-600">
                            Output
                        </div>
                        <div class="text-sm font-bold text-indigo-800 mt-2">
                            PNG QR Stickers + ZIP
                        </div>
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 no-print">

                    <button type="button"
                            id="downloadBtn"
                            onclick="downloadAllQR()"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-lg font-bold transition">
                        ⬇ Download All QR
                    </button>

                    <a href="equipment.php"
                       class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-800 px-5 py-3 rounded-lg font-bold transition">
                        🖥️ View Equipment
                    </a>

                </div>

                <div id="progressBox" class="hidden mt-6">

                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-slate-700">
                            Creating QR stickers...
                        </span>

                        <span id="progressText"
                              class="text-sm font-bold text-emerald-600">
                            0%
                        </span>
                    </div>

                    <div class="progress-track">
                        <div id="progressBar" class="progress-bar"></div>
                    </div>

                    <div id="statusText"
                         class="text-xs text-slate-500 mt-2">
                        Preparing...
                    </div>
                </div>

            <?php else: ?>

                <div class="text-center py-12">

                    <div class="text-5xl mb-4">
                        🔍
                    </div>

                    <h2 class="text-xl font-bold text-slate-800">
                        No Equipment Available
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        No equipment is currently permitted for this account.
                    </p>

                    <a href="equipment.php"
                       class="inline-flex mt-5 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-semibold">
                        View My Equipment
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <div class="text-center text-xs text-slate-400 mt-6">
        NVTI Baddegama • Equipment Asset Management System
    </div>

</main>

<div id="qrContainer" class="qr-hidden"></div>

<script>
const equipment = <?= json_encode(
    $items,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
) ?>;

function wait(ms) {
    return new Promise(function(resolve) {
        setTimeout(resolve, ms);
    });
}

function createSticker(item, canvas) {

    const width = 700;
    const height = 820;

    const sticker = document.createElement('canvas');
    sticker.width = width;
    sticker.height = height;

    const ctx = sticker.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, width, height);

    ctx.fillStyle = '#12305a';
    ctx.textAlign = 'center';

    ctx.font = 'bold 22px Arial';
    ctx.fillText(
        'NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA',
        width / 2,
        42
    );

    ctx.fillStyle = '#64748b';
    ctx.font = 'bold 14px Arial';

    ctx.fillText(
        'EQUIPMENT ASSET IDENTIFICATION',
        width / 2,
        68
    );

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 32px Arial';

    ctx.fillText(
        item.itemno,
        width / 2,
        115
    );

    const qrSize = 400;
    const qrX = (width - qrSize) / 2;
    const qrY = 135;

    ctx.drawImage(
        canvas,
        qrX,
        qrY,
        qrSize,
        qrSize
    );

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 22px Arial';

    ctx.fillText(
        item.description || 'Equipment',
        width / 2,
        575
    );

    ctx.fillStyle = '#475569';
    ctx.font = '16px Arial';

    const scopeName = item.office_name
        ? item.office_name
        : (item.lab_name || '');

    const scopeText = scopeName + ' • ' + (item.type_name || '');

    ctx.fillText(
        scopeText,
        width / 2,
        603
    );

    if (item.serial) {
        ctx.fillText(
            'Serial: ' + item.serial,
            width / 2,
            630
        );
    }

    ctx.fillStyle = '#94a3b8';
    ctx.font = '13px Arial';

    ctx.fillText(
        'Scan QR to view equipment information',
        width / 2,
        690
    );

    return sticker;
}

async function createQR(item) {

    const holder = document.createElement('div');

    document.getElementById('qrContainer').appendChild(holder);

    new QRCode(holder, {
        text: item.url,
        width: 400,
        height: 400,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    for (let i = 0; i < 60; i++) {

        const canvas = holder.querySelector('canvas');

        if (canvas) {
            const sticker = createSticker(item, canvas);
            holder.remove();
            return sticker;
        }

        await wait(50);
    }

    holder.remove();

    throw new Error(
        'QR generation failed for ' + item.itemno
    );
}

async function downloadAllQR() {

    if (!equipment.length) {
        alert('No permitted equipment found.');
        return;
    }

    if (typeof QRCode === 'undefined') {
        alert('QR library could not be loaded. Please refresh the page and try again.');
        return;
    }

    if (typeof JSZip === 'undefined') {
        alert('ZIP library could not be loaded. Please refresh the page and try again.');
        return;
    }

    const button = document.getElementById('downloadBtn');
    const progressBox = document.getElementById('progressBox');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const statusText = document.getElementById('statusText');

    button.disabled = true;
    button.classList.add('opacity-60', 'cursor-not-allowed');

    progressBox.classList.remove('hidden');

    const zip = new JSZip();

    try {

        for (let i = 0; i < equipment.length; i++) {

            const item = equipment[i];

            statusText.textContent =
                'Creating ' +
                (i + 1) +
                ' of ' +
                equipment.length +
                ': ' +
                item.itemno;

            const sticker = await createQR(item);

            const base64 =
                sticker.toDataURL('image/png').split(',')[1];

            zip.file(
                item.itemno + '-QR-Sticker.png',
                base64,
                {base64: true}
            );

            const percent =
                Math.round(((i + 1) / equipment.length) * 100);

            progressBar.style.width = percent + '%';
            progressText.textContent = percent + '%';

            await wait(40);
        }

        statusText.textContent = 'Creating ZIP file...';

        const blob = await zip.generateAsync({
            type: 'blob',
            compression: 'DEFLATE',
            compressionOptions: {
                level: 6
            }
        });

        const downloadUrl =
            URL.createObjectURL(blob);

        const link =
            document.createElement('a');

        link.href = downloadUrl;

        link.download =
            'NVTI-Baddegama-QR-Codes-' +
            new Date().toISOString().slice(0, 10) +
            '.zip';

        document.body.appendChild(link);

        link.click();

        link.remove();

        URL.revokeObjectURL(downloadUrl);

        statusText.textContent =
            'Completed. ' +
            equipment.length +
            ' QR sticker(s) downloaded successfully.';

        progressBar.style.width = '100%';
        progressText.textContent = '100%';

    } catch (error) {

        console.error(error);

        statusText.textContent =
            'Error: ' + error.message;

        alert(
            'QR generation failed.\n\n' +
            error.message
        );

    } finally {

        button.disabled = false;

        button.classList.remove(
            'opacity-60',
            'cursor-not-allowed'
        );
    }
}
</script>

</body>
</html>
