<?php
$pageTitle = 'Generate QR';

require 'include/header.php';

/* =========================================================
   GET EQUIPMENT ID
   ========================================================= */
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die('Invalid equipment ID.');
}

/* =========================================================
   GET EQUIPMENT
   ========================================================= */
$stmt = $con->prepare("
    SELECT 
        e.*,
        l.lab_name,
        t.type_name
    FROM equipment e
    INNER JOIN labs l 
        ON l.id = e.lab_id
    INNER JOIN equipment_types t 
        ON t.id = e.equipment_type_id
    WHERE e.id = ?
    LIMIT 1
");

$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();
$e = $result->fetch_assoc();

if (!$e) {
    die('Equipment not found.');
}

/* =========================================================
   QR DESTINATION
   ========================================================= */

$itemno = $e['itemno'];

$url = 'https://nvtibaddegama.site/equipment/?itemno='
     . urlencode($itemno);


/* =========================================================
   DETERMINE BACK PAGE
   Admin      -> equipment.php
   Instructor -> my_equipment.php

   We use HTTP_REFERER only from allowed pages.
   ========================================================= */

$backUrl = 'equipment.php'; // Safe default

$referer = $_SERVER['HTTP_REFERER'] ?? '';

if ($referer !== '') {

    $refererPath = parse_url($referer, PHP_URL_PATH);

    if ($refererPath !== false) {

        /*
         * Instructor equipment page
         */
        if (
            strpos($refererPath, '/my_equipment.php') !== false
        ) {
            $backUrl = 'my_equipment.php';
        }

        /*
         * Admin equipment pages
         */
        elseif (
            strpos($refererPath, '/equipment.php') !== false ||
            strpos($refererPath, '/dashboard.php') !== false
        ) {
            $backUrl = 'equipment.php';
        }
    }
}
?>

<div class="min-h-screen bg-slate-100 py-8 px-4">

    <div class="max-w-2xl mx-auto">

        <!-- =================================================
             QR CARD
             ================================================= -->

        <div
            id="qrSticker"
            class="bg-white rounded-3xl shadow-xl overflow-hidden"
        >

            <!-- HEADER -->

            <div class="text-center px-6 pt-7">

                <div class="text-sm md:text-base font-extrabold text-blue-900">
                    NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA
                </div>

                <div class="text-xs font-bold text-slate-500 mt-1">
                    EQUIPMENT ASSET IDENTIFICATION
                </div>

            </div>


            <!-- ASSET ID -->

            <div class="text-center mt-5 px-5">

                <div
                    class="text-2xl md:text-3xl font-extrabold
                           text-slate-900 tracking-wide"
                >
                    <?= htmlspecialchars($itemno) ?>
                </div>

            </div>


            <!-- QR -->

            <div
                class="flex justify-center items-center
                       py-6"
            >

                <div
                    id="qrcode"
                    class="bg-white p-3 rounded-xl"
                ></div>

            </div>


            <!-- EQUIPMENT DETAILS -->

            <div class="text-center px-5 pb-5">

                <div class="text-lg font-extrabold text-slate-800">
                    <?= htmlspecialchars($e['description_model']) ?>
                </div>

                <div class="text-sm text-slate-500 mt-1">
                    <?= htmlspecialchars($e['lab_name']) ?>
                    <span class="mx-1">•</span>
                    <?= htmlspecialchars($e['type_name']) ?>
                </div>

                <?php if (!empty($e['serial_no'])): ?>

                    <div class="text-xs text-slate-400 mt-2">
                        Serial:
                        <?= htmlspecialchars($e['serial_no']) ?>
                    </div>

                <?php endif; ?>


                <div class="text-xs text-slate-400 mt-4 break-all">
                    Scan QR to view equipment information
                </div>

            </div>


            <!-- BUTTONS -->

            <div
                class="no-print
                       flex flex-wrap justify-center gap-3
                       px-5 pb-7"
            >

                <!-- DOWNLOAD -->

                <button
                    type="button"
                    onclick="downloadQR()"
                    class="inline-flex items-center gap-2
                           bg-blue-600 hover:bg-blue-700
                           text-white font-semibold
                           px-5 py-3 rounded-xl
                           shadow-sm transition"
                >
                    ↓ Download QR
                </button>


                <!-- PRINT -->

                <button
                    type="button"
                    onclick="printSticker()"
                    class="inline-flex items-center gap-2
                           bg-emerald-600 hover:bg-emerald-700
                           text-white font-semibold
                           px-5 py-3 rounded-xl
                           shadow-sm transition"
                >
                    🖨 Print Sticker
                </button>


                <!-- BACK -->

                <a
                    href="<?= htmlspecialchars($backUrl) ?>"
                    class="inline-flex items-center gap-2
                           bg-slate-200 hover:bg-slate-300
                           text-slate-800 font-semibold
                           px-5 py-3 rounded-xl
                           transition"
                >
                    ← Back
                </a>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     QR CODE LIBRARY
     ========================================================= -->

<script
    src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js">
</script>


<script>

    /* =====================================================
       QR DATA
       ===================================================== */

    const qrUrl = <?= json_encode($url) ?>;

    const qrContainer = document.getElementById('qrcode');


    /* =====================================================
       GENERATE QR
       ===================================================== */

    new QRCode(qrContainer, {

        text: qrUrl,

        width: 260,

        height: 260,

        colorDark: '#000000',

        colorLight: '#ffffff',

        correctLevel: QRCode.CorrectLevel.H

    });


    /* =====================================================
       DOWNLOAD QR
       ===================================================== */

    /* =====================================================
       CREATE COMPLETE QR STICKER IMAGE
       Download and Print use the SAME professional design.
       ===================================================== */

    function createStickerCanvas() {

        const qrCanvas = qrContainer.querySelector('canvas');

        if (!qrCanvas) {
            return null;
        }

        const canvas = document.createElement('canvas');

        /* 70mm x 100mm sticker ratio */
        canvas.width = 700;
        canvas.height = 1000;

        const ctx = canvas.getContext('2d');

        /* White sticker background */
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        /* Thin professional border */
        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 3;
        ctx.strokeRect(8, 8, 684, 984);

        /* Asset ID */
        ctx.textAlign = 'center';
        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 42px Arial';

        ctx.fillText(
            <?= json_encode($itemno) ?>,
            350,
            72
        );

        /* QR Code */
        const qrSize = 500;

        ctx.drawImage(
            qrCanvas,
            100,
            105,
            qrSize,
            qrSize
        );

        /* Equipment name */
        ctx.fillStyle = '#111827';
        ctx.font = 'bold 30px Arial';

        ctx.fillText(
            <?= json_encode($e['description_model']) ?>,
            350,
            665
        );

        /* Laboratory + Type */
        ctx.fillStyle = '#475569';
        ctx.font = '20px Arial';

        ctx.fillText(
            <?= json_encode($e['lab_name'] . ' • ' . $e['type_name']) ?>,
            350,
            705
        );

        /* Serial */
        <?php if (!empty($e['serial_no'])): ?>

        ctx.fillStyle = '#64748b';
        ctx.font = '18px Arial';

        ctx.fillText(
            'Serial: ' + <?= json_encode($e['serial_no']) ?>,
            350,
            745
        );

        <?php endif; ?>

        /* Bottom instruction */
        ctx.fillStyle = '#94a3b8';
        ctx.font = '16px Arial';

        ctx.fillText(
            'Scan QR to view equipment information',
            350,
            795
        );

        return canvas;
    }


    /* =====================================================
       DOWNLOAD COMPLETE STICKER
       ===================================================== */

    function downloadQR() {

        const stickerCanvas = createStickerCanvas();

        if (!stickerCanvas) {

            alert('QR code is not ready yet. Please try again.');

            return;
        }

        const link = document.createElement('a');

        link.download =
            <?= json_encode($itemno . '-QR-Sticker.png') ?>;

        link.href = stickerCanvas.toDataURL('image/png');

        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);
    }


    /* =====================================================
       PRINT COMPLETE STICKER
       ===================================================== */

    function printSticker() {

        const stickerCanvas = createStickerCanvas();

        if (!stickerCanvas) {

            alert('QR code is not ready yet. Please try again.');

            return;
        }

        const imageData =
            stickerCanvas.toDataURL('image/png');

        const printWindow =
            window.open('', '_blank', 'width=500,height=800');

        if (!printWindow) {

            alert('Please allow pop-ups for printing.');

            return;
        }

        printWindow.document.open();

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>

                <title><?= htmlspecialchars($itemno) ?> - QR Sticker</title>

                <style>

                    @page {
                        size: 70mm 100mm;
                        margin: 0;
                    }

                    html,
                    body {
                        margin: 0;
                        padding: 0;
                        width: 70mm;
                        height: 100mm;
                        background: #ffffff;
                    }

                    .sticker {
                        width: 70mm;
                        height: 100mm;
                        margin: 0;
                        padding: 0;
                    }

                    .sticker img {
                        width: 70mm;
                        height: 100mm;
                        display: block;
                    }

                </style>

            </head>

            <body>

                <div class="sticker">
                    <img src="${imageData}">
                </div>

                <script>

                    window.onload = function () {

                        setTimeout(function () {

                            window.print();

                        }, 300);

                    };

                    window.onafterprint = function () {

                        window.close();

                    };

                <\/script>

            </body>
            </html>
        `);

        printWindow.document.close();
    }

</script>


<!-- =========================================================
     PRINT CSS
     ========================================================= -->

<style>

    @media print {

        @page {

            size: A4 portrait;

            margin: 10mm;

        }


        html,
        body {

            margin: 0 !important;

            padding: 0 !important;

            background: #ffffff !important;

        }


        body * {

            visibility: hidden;

        }


        #qrSticker,
        #qrSticker * {

            visibility: visible;

        }


        #qrSticker {

            position: absolute;

            left: 50%;

            top: 10mm;

            transform: translateX(-50%);

            width: 90mm !important;

            max-width: 90mm !important;

            background: #ffffff !important;

            box-shadow: none !important;

            border: 1px solid #cbd5e1;

            border-radius: 8px;

        }


        #qrcode {

            display: flex !important;

            justify-content: center !important;

            align-items: center !important;

        }


        #qrcode canvas {

            width: 52mm !important;

            height: 52mm !important;

        }


        .no-print {

            display: none !important;

        }

    }

</style>


<?php
require 'include/footer.php';
?>