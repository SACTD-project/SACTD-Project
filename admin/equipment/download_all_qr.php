<?php
require 'include/auth.php';

$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

$where = [];
$params = [];
$bind = '';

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
        JOIN labs l ON l.id=e.lab_id
        JOIN equipment_types t ON t.id=e.equipment_type_id";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY e.itemno ASC';

$stmt = $con->prepare($sql);
if (!$stmt) die('Database error: ' . htmlspecialchars($con->error));

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$items = [];

while ($r = $result->fetch_assoc()) {
    $items[] = [
        'itemno' => $r['itemno'],
        'description' => $r['description_model'],
        'lab' => $r['lab_name'],
        'type' => $r['type_name'],
        'qty' => max(1, (int)($r['qty'] ?? 1)),
        'url' => 'https://nvtibaddegama.site/equipment/?itemno=' . urlencode($r['itemno'])
    ];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Download All QR - NVTI Baddegama</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
body{margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#172b4d}
.container{max-width:850px;margin:40px auto;background:#fff;border-radius:16px;padding:28px;box-shadow:0 10px 30px rgba(15,23,42,.1)}
h1{margin:0 0 6px;color:#0f2748}.subtitle{color:#64748b;margin-bottom:20px}
.summary{background:#f8fafc;border:1px solid #dbe3ec;border-radius:10px;padding:14px;margin-bottom:20px}
button,a{display:inline-block;border:0;border-radius:8px;padding:11px 17px;font-weight:700;text-decoration:none;cursor:pointer;margin-right:7px}
.download{background:#059669;color:#fff}.download:disabled{opacity:.55;cursor:not-allowed}
.back{background:#e2e8f0;color:#172b4d}
.progress{margin-top:18px;display:none}.progress-bar{height:10px;background:#e2e8f0;border-radius:10px;overflow:hidden}
.progress-fill{height:100%;width:0;background:#0f766e;transition:width .2s}
#status{margin-top:8px;font-size:13px;color:#64748b}
.hidden-qrs{position:absolute;left:-99999px;top:-99999px}
.qr-item{width:1px;height:1px}
</style>
</head>
<body>

<div class="container">
    <h1>Download All QR Codes</h1>
    <div class="subtitle">NVTI Baddegama Equipment Asset Identification</div>

    <div class="summary">
        <strong><?= count($items) ?></strong> equipment record(s) found for the current search/filter.
        <br>
        Each QR will be created as a professional sticker containing Asset ID, QR, model, lab/type and NVTI Baddegama identification.
    </div>

    <?php if ($items): ?>
        <button id="downloadBtn" class="download" onclick="downloadAllQR()">
            Download All QR
        </button>
    <?php else: ?>
        <div style="color:#b91c1c;font-weight:700;margin-bottom:15px">
            No equipment found for the current search/filter.
        </div>
    <?php endif; ?>

    <a class="back" href="manage_equipment.php?<?= htmlspecialchars(http_build_query([
        'q'=>$q,'lab'=>$lab,'type'=>$type
    ])) ?>">
        Back to Equipment
    </a>

    <div class="progress" id="progressBox">
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
        <div id="status">Preparing QR codes...</div>
    </div>
</div>

<div class="hidden-qrs" id="qrContainer"></div>

<script>
const equipment = <?= json_encode($items, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;

function wait(ms){return new Promise(r=>setTimeout(r,ms));}

function makeSticker(item, qrCanvas){
    /*
     * FINAL APPROVED QR STICKER
     * Only these 5 elements are displayed:
     * 1. Asset ID
     * 2. Large QR
     * 3. Description / Model
     * 4. Lab • Equipment Type
     * 5. NVTI Baddegama • Equipment Asset Identification
     */
    const c = document.createElement('canvas');

    // Portrait sticker
    c.width = 1000;
    c.height = 1200;

    const x = c.getContext('2d');

    // White background
    x.fillStyle = '#ffffff';
    x.fillRect(0, 0, 1000, 1200);

    // Professional light border
    x.strokeStyle = '#d7dee8';
    x.lineWidth = 4;
    x.strokeRect(18, 18, 964, 1164);

    x.textAlign = 'center';
    x.textBaseline = 'middle';

    // --------------------------------------------------
    // 1. ASSET ID
    // --------------------------------------------------
    x.fillStyle = '#0f2748';
    x.font = 'bold 72px Arial';

    let assetId = String(item.itemno || '');

    if (assetId.length > 24) {
        x.font = 'bold 58px Arial';
    }

    x.fillText(assetId, 500, 105);

    // --------------------------------------------------
    // 2. LARGE QR
    // --------------------------------------------------
    // Large QR with enough white space for reliable scanning.
    x.drawImage(qrCanvas, 150, 180, 700, 700);

    // --------------------------------------------------
    // 3. DESCRIPTION / MODEL
    // --------------------------------------------------
    x.fillStyle = '#172b4d';
    x.font = 'bold 42px Arial';

    let description = String(item.description || '');

    if (description.length > 32) {
        description = description.substring(0, 32) + '...';
    }

    x.fillText(description, 500, 940);

    // --------------------------------------------------
    // 4. LAB • EQUIPMENT TYPE
    // --------------------------------------------------
    x.fillStyle = '#172b4d';
    x.font = 'bold 40px Arial';

    let labType = String(item.lab || '') + ' • ' + String(item.type || '');

    if (labType.length > 58) {
        labType = labType.substring(0, 58) + '...';
    }

    x.fillText(labType, 500, 1005);

    // --------------------------------------------------
    // 5. FOOTER
    // --------------------------------------------------
    x.fillStyle = '#94a3b8';
    x.font = '36px Arial';

    x.fillText(
        'NVTI Baddegama • Equipment Asset Identification',
        500,
        1115
    );

    return c;
}

async function createQR(item,index){
    const holder=document.createElement('div');
    holder.className='qr-item';
    document.getElementById('qrContainer').appendChild(holder);

    new QRCode(holder,{
        text:item.url,
        width:400,
        height:400,
        colorDark:'#000000',
        colorLight:'#ffffff',
        correctLevel:QRCode.CorrectLevel.H
    });

    for(let i=0;i<40;i++){
        const canvas=holder.querySelector('canvas');
        if(canvas)return makeSticker(item,canvas);
        await wait(50);
    }

    throw new Error('QR generation failed for '+item.itemno);
}

async function downloadAllQR(){
    if(!equipment.length){alert('No equipment found.');return;}

    const btn=document.getElementById('downloadBtn');
    const box=document.getElementById('progressBox');
    const fill=document.getElementById('progressFill');
    const status=document.getElementById('status');

    btn.disabled=true;
    box.style.display='block';

    const zip=new JSZip();

    try{
        for(let i=0;i<equipment.length;i++){
            const item=equipment[i];

            status.textContent='Creating QR '+(i+1)+' of '+equipment.length+': '+item.itemno;

            const sticker=await createQR(item,i);
            const base64=sticker.toDataURL('image/png').split(',')[1];

            zip.file(item.itemno+'-QR-Sticker.png',base64,{base64:true});

            fill.style.width=((i+1)/equipment.length*100)+'%';
            await wait(40);
        }

        status.textContent='Creating ZIP file...';

        const blob=await zip.generateAsync({
            type:'blob',
            compression:'DEFLATE',
            compressionOptions:{level:6}
        });

        const url=URL.createObjectURL(blob);
        const a=document.createElement('a');

        a.href=url;
        a.download='NVTI-Baddegama-QR-Codes-'+new Date().toISOString().slice(0,10)+'.zip';

        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);

        status.textContent='Completed. '+equipment.length+' QR sticker(s) downloaded.';
    }catch(e){
        console.error(e);
        status.textContent='Error: '+e.message;
        alert('QR generation failed.\n\n'+e.message);
    }finally{
        btn.disabled=false;
    }
}
</script>
</body>
</html>