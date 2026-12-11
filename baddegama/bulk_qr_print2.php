<?php
require 'include/auth.php';

$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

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

$sql = "SELECT e.itemno, e.description_model, e.qty,
               l.lab_name, t.type_name
        FROM equipment e
        JOIN labs l ON l.id = e.lab_id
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
        'itemno'      => $r['itemno'],
        'description' => $r['description_model'],
        'lab'         => $r['lab_name'],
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
    body{background:#fff}
    .toolbar,.info{display:none!important}
    .sheet-wrap{padding:0}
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
        <div class="toolbar-sub"><?= count($items) ?> equipment • <?= $pages ?> A4 page(s) • 20 stickers per page (4 × 5)</div>
    </div>

    <div class="toolbar-actions">
        <button class="btn btn-print" onclick="window.print()">🖨 Print A4</button>
        <a class="btn btn-blue" href="download_all_qr.php?<?= htmlspecialchars(http_build_query([
            'q'=>$q,'lab'=>$lab,'type'=>$type
        ])) ?>">⬇ Download QR ZIP</a>
        <a class="btn btn-back" href="manage_equipment.php?<?= htmlspecialchars(http_build_query([
            'q'=>$q,'lab'=>$lab,'type'=>$type
        ])) ?>">← Back</a>
    </div>
</div>

<div class="info">
    <div class="info-box">
        <div class="info-title">A4 QR Sticker Preview</div>
        <div class="info-text">
            Each equipment receives one sticker. QR destination:
            <strong>https://nvtibaddegama.site/equipment/?itemno=ASSET-ID</strong>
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
        '<div class="meta" title="' + escapeHtml(item.lab + ' • ' + item.type) + '">' +
            escapeHtml(item.lab + ' • ' + item.type) +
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

buildSheets().catch(function(error){
    console.error(error);
    alert('QR generation failed: ' + error.message);
});
</script>

<?php endif; ?>

</body>
</html>