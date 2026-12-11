<?php
require 'include/auth.php';

$q      = trim($_GET['q'] ?? '');
$lab    = (int)($_GET['lab'] ?? 0);
$type   = (int)($_GET['type'] ?? 0);
$office = (int)($_GET['office'] ?? 0);

/* -------------------------------------------------------------
   Filter lists
   ------------------------------------------------------------- */
$labs = [];
$types = [];
$offices = [];

$r = $con->query("SELECT id, lab_code, lab_name FROM labs WHERE status='Active' ORDER BY lab_name");
if ($r) while ($row = $r->fetch_assoc()) $labs[] = $row;

$r = $con->query("SELECT id, type_name FROM equipment_types ORDER BY type_name");
if ($r) while ($row = $r->fetch_assoc()) $types[] = $row;

$r = $con->query("SELECT id, office_code, office_name, office_type FROM offices WHERE status='Active' ORDER BY office_type, office_name");
if ($r) while ($row = $r->fetch_assoc()) $offices[] = $row;

/* -------------------------------------------------------------
   Permission is unchanged: this page remains the existing bulk
   QR printing page. Filters only narrow the displayed records.
   ------------------------------------------------------------- */
$where  = [];
$params = [];
$bind   = '';

if ($q !== '') {
    $where[] = '(e.itemno LIKE ? OR e.description_model LIKE ? OR e.serial_no LIKE ? OR e.ib_no LIKE ?)';
    $v = '%' . $q . '%';
    $params = [$v, $v, $v, $v];
    $bind = 'ssss';
}

if ($lab > 0) {
    $where[] = 'e.lab_id = ?';
    $params[] = $lab;
    $bind .= 'i';
}

if ($type > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $type;
    $bind .= 'i';
}

if ($office > 0) {
    $where[] = 'e.office_id = ?';
    $params[] = $office;
    $bind .= 'i';
}

$sql = "SELECT e.id, e.itemno, e.description_model, e.qty,
               COALESCE(l.lab_name, o.office_name, 'Unassigned') AS location_name,
               CASE
                   WHEN e.lab_id IS NOT NULL THEN 'Laboratory'
                   WHEN e.office_id IS NOT NULL THEN o.office_type
                   ELSE 'Unassigned'
               END AS scope_name,
               t.type_name
        FROM equipment e
        LEFT JOIN labs l ON l.id = e.lab_id
        LEFT JOIN offices o ON o.id = e.office_id
        JOIN equipment_types t ON t.id = e.equipment_type_id";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY e.itemno ASC';

$stmt = $con->prepare($sql);
if (!$stmt) {
    die('Database error: ' . htmlspecialchars($con->error));
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$items = [];

while ($r = $result->fetch_assoc()) {
    $items[] = [
        'id'          => (int)$r['id'],
        'itemno'      => $r['itemno'],
        'description' => $r['description_model'],
        'location'    => $r['location_name'],
        'scope'       => $r['scope_name'],
        'type'        => $r['type_name'],
        'qty'         => max(1, (int)($r['qty'] ?? 1)),
        'url'         => 'https://nvtibaddegama.site/equipment/?itemno=' . urlencode($r['itemno'])
    ];
}

$pages = (int)ceil(count($items) / 20);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>A4 Bulk QR Sticker Printing - NVTI Baddegama</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>
*{box-sizing:border-box}

body{
    margin:0;
    background:#eef2f7;
    font-family:Arial,Helvetica,sans-serif;
    color:#172b4d;
}

.toolbar{
    position:sticky;
    top:0;
    z-index:100;
    background:#071020;
    color:#fff;
    padding:12px 18px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
}

.toolbar-title{
    font-weight:800;
    font-size:16px;
}

.toolbar-sub{
    color:#94a3b8;
    font-size:12px;
    margin-top:3px;
}

.toolbar-actions{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}

.btn{
    border:0;
    border-radius:8px;
    padding:10px 15px;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}

.btn-print{background:#059669;color:#fff}
.btn-back{background:#e2e8f0;color:#172b4d}
.btn-blue{background:#2563eb;color:#fff}

.info{
    max-width:1100px;
    margin:18px auto 8px;
    padding:0 12px;
}

.info-box{
    background:#fff;
    border:1px solid #dbe3ec;
    border-radius:12px;
    padding:14px 16px;
    box-shadow:0 4px 14px rgba(15,23,42,.06);
}

.info-title{
    font-weight:800;
    font-size:18px;
}

.info-text{
    margin-top:4px;
    color:#64748b;
    font-size:13px;
}

.filter-panel{
    max-width:1100px;
    margin:14px auto 10px;
    padding:0 12px;
}
.filter-card{
    background:#fff;
    border:1px solid #dbe3ec;
    border-radius:14px;
    padding:16px;
    box-shadow:0 4px 16px rgba(15,23,42,.06);
}
.filter-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:12px;
}
.filter-title{font-size:16px;font-weight:800;color:#0f2748}
.filter-help{font-size:12px;color:#64748b;margin-top:3px}
.filter-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr auto;
    gap:10px;
    align-items:end;
}
.filter-field label{
    display:block;
    font-size:11px;
    font-weight:800;
    color:#475569;
    margin-bottom:5px;
    text-transform:uppercase;
}
.filter-input{
    width:100%;
    min-height:40px;
    border:1px solid #cbd5e1;
    border-radius:9px;
    padding:9px 10px;
    background:#fff;
    color:#172b4d;
    outline:none;
}
.filter-input:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.10)}
.filter-actions{display:flex;gap:7px}
.btn-filter{background:#2563eb;color:#fff}
.btn-clear{background:#e2e8f0;color:#172b4d}
.select-panel{
    max-width:1100px;
    margin:10px auto 12px;
    padding:0 12px;
}
.select-card{
    background:#fff;
    border:1px solid #dbe3ec;
    border-radius:14px;
    padding:14px 16px;
    box-shadow:0 4px 16px rgba(15,23,42,.05);
}
.select-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:10px;
}
.select-title{font-size:15px;font-weight:800;color:#0f2748}
.select-count{font-size:12px;font-weight:800;color:#2563eb;background:#eff6ff;padding:6px 10px;border-radius:999px}
.select-actions{display:flex;gap:7px;flex-wrap:wrap}
.small-btn{border:1px solid #cbd5e1;background:#f8fafc;color:#334155;border-radius:8px;padding:7px 10px;font-size:11px;font-weight:800;cursor:pointer}
.small-btn:hover{background:#f1f5f9}
.equipment-select-list{max-height:280px;overflow:auto;border:1px solid #e2e8f0;border-radius:10px}
.select-row{display:grid;grid-template-columns:30px 1.3fr 1.5fr 1fr .8fr;gap:10px;align-items:center;padding:9px 11px;border-bottom:1px solid #eef2f7;font-size:12px}
.select-row:last-child{border-bottom:0}
.select-row:hover{background:#f8fafc}
.select-row.head{background:#f8fafc;color:#64748b;font-size:10px;font-weight:800;text-transform:uppercase;position:sticky;top:0;z-index:2}
.select-row input{width:16px;height:16px;accent-color:#2563eb}
.no-selection{display:none;margin-top:8px;color:#b45309;font-size:12px;font-weight:700}
@media(max-width:900px){
    .filter-grid{grid-template-columns:1fr 1fr}
    .filter-actions{grid-column:1/-1}
    .select-row{grid-template-columns:30px 1fr 1fr}
    .select-row .optional{display:none}
}
@media(max-width:600px){
    .filter-grid{grid-template-columns:1fr}
    .filter-actions{grid-column:auto}
    .filter-actions .btn{flex:1}
    .toolbar{align-items:flex-start;flex-direction:column}
    .toolbar-actions{width:100%}
}

.sheet-wrap{
    padding:10px 0 30px;
}

.sheet{
    width:194mm;
    min-height:281mm;
    margin:0 auto 16px;
    padding:5mm;
    background:#fff;
    box-shadow:0 8px 25px rgba(15,23,42,.12);

    display:grid;
    grid-template-columns:repeat(4, 44mm);
    grid-template-rows:repeat(5, 52mm);
    gap:2mm;
    align-content:start;
}

.sticker{
    width:44mm;
    height:52mm;
    border:0.35mm solid #cbd5e1;
    border-radius:2.5mm;
    background:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    overflow:hidden;
    padding:2mm 1.5mm 1mm;
    text-align:center;
}

.brand{
    width:100%;
    font-size:7.2pt;
    font-weight:800;
    color:#0f2748;
    line-height:1.05;
    white-space:nowrap;
}

.subtitle{
    margin-top:.6mm;
    font-size:5.8pt;
    color:#64748b;
    font-weight:700;
}

.asset{
    margin-top:1.3mm;
    width:100%;
    font-size:8.5pt;
    line-height:1.05;
    font-weight:900;
    color:#071a33;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.qr{
    width:31mm;
    height:31mm;
    margin:1.5mm auto 1mm;
    display:flex;
    align-items:center;
    justify-content:center;
}

.qr img,
.qr canvas{
    width:31mm !important;
    height:31mm !important;
    display:block;
}

.equipment{
    width:100%;
    font-size:6.8pt;
    font-weight:800;
    line-height:1.05;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.meta{
    width:100%;
    margin-top:.7mm;
    font-size:5.7pt;
    color:#64748b;
    line-height:1.05;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.qty{
    margin-top:.8mm;
    font-size:5.9pt;
    color:#087f5b;
    font-weight:800;
}

.scan{
    margin-top:auto;
    font-size:5.2pt;
    color:#94a3b8;
    line-height:1;
}

.hidden-qrs{
    position:absolute;
    left:-99999px;
    top:-99999px;
}

.qr-holder{
    width:31mm;
    height:31mm;
}

.empty{
    max-width:700px;
    margin:50px auto;
    background:#fff;
    border-radius:14px;
    padding:35px;
    text-align:center;
}

@media print{
    html,body{
        margin:0!important;
        padding:0!important;
        background:#fff!important;
    }

    /* Screen-only controls must never consume print-page space. */
    .toolbar,
    .info,
    .filter-panel,
    .select-panel,
    .no-selection,
    .empty{
        display:none!important;
    }

    .sheet-wrap{
        padding:0!important;
        margin:0!important;
    }
    .sheet{
        width:194mm;
        height:281mm;
        min-height:281mm;
        margin:0 auto;
        padding:5mm;
        box-shadow:none;
        page-break-after:always;
        break-after:page;
        display:grid;
        grid-template-columns:repeat(4, 44mm);
        grid-template-rows:repeat(5, 52mm);
        gap:2mm;
        align-content:start;
    }
    .sheet:last-child{
        page-break-after:auto;
        break-after:auto;
    }
}

@page{
    size:A4 portrait;
    margin:8mm;
}
</style>
</head>

<body>

<div class="toolbar">
    <div>
        <div class="toolbar-title">NVTI Baddegama • A4 Bulk QR Sticker Printing</div>
        <div class="toolbar-sub"><?= count($items) ?> matching equipment • <?= $pages ?> A4 page(s) • 20 stickers per page (4 × 5)</div>
    </div>

    <div class="toolbar-actions">
        <button class="btn btn-print" id="printBtn" type="button">🖨 Print Selected A4</button>
        <button class="btn btn-blue" id="downloadZipBtn" type="button">⬇ Download Selected QR ZIP</button>
        <a class="btn btn-back" href="dashboard.php?<?= htmlspecialchars(http_build_query([
            'q'=>$q,'lab'=>$lab,'type'=>$type,'office'=>$office
        ])) ?>">← Back</a>
    </div>
</div>

<div class="filter-panel">
    <div class="filter-card">
        <div class="filter-head">
            <div>
                <div class="filter-title">QR Equipment Filters</div>
                <div class="filter-help">Filter the equipment list before selecting assets for A4 QR printing.</div>
            </div>
            <div class="select-count"><?= count($items) ?> matching</div>
        </div>

        <form method="get">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Search Equipment</label>
                    <input class="filter-input" type="text" name="q"
                           value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Asset ID, serial, IB No, model...">
                </div>

                <div class="filter-field">
                    <label>Laboratory</label>
                    <select class="filter-input" name="lab">
                        <option value="0">All Laboratories</option>
                        <?php foreach ($labs as $row): ?>
                            <option value="<?= (int)$row['id'] ?>" <?= $lab === (int)$row['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['lab_name']) ?> (<?= htmlspecialchars($row['lab_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-field">
                    <label>Equipment Type</label>
                    <select class="filter-input" name="type">
                        <option value="0">All Equipment Types</option>
                        <?php foreach ($types as $row): ?>
                            <option value="<?= (int)$row['id'] ?>" <?= $type === (int)$row['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['type_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-field">
                    <label>Office / Store</label>
                    <select class="filter-input" name="office">
                        <option value="0">All Offices / Stores</option>
                        <?php foreach ($offices as $row): ?>
                            <option value="<?= (int)$row['id'] ?>" <?= $office === (int)$row['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['office_name']) ?> (<?= htmlspecialchars($row['office_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="btn btn-filter" type="submit">🔎 Filter</button>
                    <a class="btn btn-clear" href="bulk_qr_print.php">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($items): ?>
<div class="select-panel">
    <div class="select-card">
        <div class="select-head">
            <div>
                <div class="select-title">Select Equipment for Printing</div>
                <div class="filter-help">Select only the assets you want to print. The preview and Print A4 button will use your selection.</div>
            </div>
            <div class="select-actions">
                <button type="button" class="small-btn" id="selectAllBtn">✓ Select All</button>
                <button type="button" class="small-btn" id="clearAllBtn">Clear Selection</button>
            </div>
        </div>
        <div class="equipment-select-list">
            <div class="select-row head">
                <div></div><div>Asset ID</div><div>Equipment</div><div class="optional">Location</div><div class="optional">Type</div>
            </div>
            <?php foreach ($items as $item): ?>
                <label class="select-row equipment-choice">
                    <div><input type="checkbox" class="equipment-check" value="<?= (int)$item['id'] ?>" checked></div>
                    <div><strong><?= htmlspecialchars($item['itemno']) ?></strong></div>
                    <div><?= htmlspecialchars($item['description']) ?></div>
                    <div class="optional"><?= htmlspecialchars($item['location']) ?></div>
                    <div class="optional"><?= htmlspecialchars($item['type']) ?></div>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="no-selection" id="noSelection">Please select at least one equipment asset before printing.</div>
    </div>
</div>
<?php endif; ?>

<div class="info">
    <div class="info-box">
        <div class="info-title">A4 QR Sticker Preview</div>
        <div class="info-text">
            Each equipment receives one sticker. QR destination:
            <strong>https://nvtibaddegama.site/equipment/index.php?itemno=ASSET-ID</strong>
        </div>
    </div>
</div>

<?php if (!$items): ?>

<div class="empty">
    <h2>No equipment found</h2>
    <p>There are no equipment records for the current search/filter.</p>
</div>

<?php else: ?>

<div class="sheet-wrap" id="sheetWrap"></div>
<div class="hidden-qrs" id="qrContainer"></div>

<script>
const equipment = <?= json_encode($items, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;

function wait(ms){
    return new Promise(function(resolve){
        setTimeout(resolve, ms);
    });
}

function escapeHtml(value){
    return String(value ?? '')
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;')
        .replace(/'/g,'&#039;');
}

function makeSticker(item, qrCanvas){
    const div = document.createElement('div');
    div.className = 'sticker';

    const qty = String(item.qty).padStart(2,'0');

    div.innerHTML =
        '<div class="brand">NATIONAL VOCATIONAL TRAINING INSTITUTE</div>' +
        '<div class="subtitle">NVTI BADDEGAMA • EQUIPMENT ASSET</div>' +
        '<div class="asset" title="' + escapeHtml(item.itemno) + '">' +
            escapeHtml(item.itemno) +
        '</div>' +
        '<div class="qr"></div>' +
        '<div class="equipment" title="' + escapeHtml(item.description) + '">' +
            escapeHtml(item.description) +
        '</div>' +
        '<div class="meta" title="' + escapeHtml(item.location + ' • ' + item.scope + ' • ' + item.type) + '">' +
            escapeHtml(item.location + ' • ' + item.scope + ' • ' + item.type) +
        '</div>' +
        '<div class="qty">Quantity: ' + escapeHtml(qty) + '</div>' +
        '<div class="scan">Scan QR to view equipment information</div>';

    const qrBox = div.querySelector('.qr');

    // IMPORTANT: cloneNode() copies the canvas element but NOT its QR pixels.
    // Convert the generated canvas to a PNG image before inserting it.
    const qrImg = document.createElement('img');
    qrImg.src = qrCanvas.toDataURL('image/png');
    qrImg.alt = 'QR Code - ' + item.itemno;
    qrImg.width = 420;
    qrImg.height = 420;
    qrBox.appendChild(qrImg);

    return div;
}

async function createQR(item){
    const holder = document.createElement('div');
    holder.className = 'qr-holder';

    document.getElementById('qrContainer').appendChild(holder);

    new QRCode(holder, {
        text: item.url,
        width: 500,
        height: 500,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    for(let i=0;i<50;i++){
        const canvas = holder.querySelector('canvas');

        if(canvas){
            return makeSticker(item, canvas);
        }

        await wait(50);
    }

    throw new Error('QR generation failed for ' + item.itemno);
}

async function buildSheets(){
    const wrap = document.getElementById('sheetWrap');

    let sheet = null;

    for(let i=0;i<equipment.length;i++){

        if(i % 20 === 0){
            sheet = document.createElement('div');
            sheet.className = 'sheet';
            wrap.appendChild(sheet);
        }

        const sticker = await createQR(equipment[i]);
        sheet.appendChild(sticker);

        await wait(15);
    }
}

document.addEventListener('DOMContentLoaded', function(){
    const checks = Array.prototype.slice.call(document.querySelectorAll('.equipment-check'));
    const printBtn = document.getElementById('printBtn');
    const downloadZipBtn = document.getElementById('downloadZipBtn');
    const noSelection = document.getElementById('noSelection');

    function updateSelection(){
        const selected = checks.filter(function(c){ return c.checked; }).map(function(c){ return c.value; });
        document.querySelectorAll('.sticker').forEach(function(sticker, index){
            const item = equipment[index];
            sticker.style.display = selected.indexOf(String(item.id)) >= 0 ? '' : 'none';
        });
        if(noSelection) noSelection.style.display = selected.length ? 'none' : 'block';
    }

    checks.forEach(function(c){ c.addEventListener('change', updateSelection); });

    const selectAllBtn = document.getElementById('selectAllBtn');
    const clearAllBtn = document.getElementById('clearAllBtn');

    if(selectAllBtn){
        selectAllBtn.addEventListener('click', function(){
            checks.forEach(function(c){ c.checked = true; });
            updateSelection();
        });
    }
    if(clearAllBtn){
        clearAllBtn.addEventListener('click', function(){
            checks.forEach(function(c){ c.checked = false; });
            updateSelection();
        });
    }

    if(printBtn){
        printBtn.addEventListener('click', function(){
            const selected = checks.filter(function(c){ return c.checked; });
            if(!selected.length){
                if(noSelection) noSelection.style.display = 'block';
                alert('Please select at least one equipment asset.');
                return;
            }
            updateSelection();
            window.print();
        });
    }

    if(downloadZipBtn){
        downloadZipBtn.addEventListener('click', function(){
            const selected = checks.filter(function(c){ return c.checked; }).map(function(c){ return c.value; });

            if(!selected.length){
                if(noSelection) noSelection.style.display = 'block';
                alert('Please select at least one equipment asset.');
                return;
            }

            // Send the exact checkbox selection to download_all_qr.php.
            // This prevents the old behaviour of downloading all matching equipment.
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'download_all_qr.php';
            form.style.display = 'none';

            selected.forEach(function(id){
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        });
    }

    // QR sheets are generated asynchronously. The selection state is applied
    // after the preview has been built as well.
    window.applyQRSelection = updateSelection;
});

buildSheets().then(function(){
    if (window.applyQRSelection) window.applyQRSelection();
}).catch(function(error){
    console.error(error);
    alert('QR generation failed: ' + error.message);
});
</script>

Success!

<?php endif; ?>

</body>
</html>