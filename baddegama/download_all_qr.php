<?php
require 'include/auth.php';

$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

// When Bulk QR Printing sends checkbox selections, use only those IDs.
$selectedIds = array_values(array_unique(array_filter(array_map('intval', $_POST['ids'] ?? []))));

$where = [];
$params = [];
$bind = '';

if ($selectedIds) {
    $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
    $where[] = "e.id IN ($placeholders)";
    foreach ($selectedIds as $id) {
        $params[] = $id;
        $bind .= 'i';
    }
} else {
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
}

$sql = "SELECT e.itemno, e.description_model, e.qty,
               COALESCE(l.lab_name, o.office_name, 'Unassigned') AS location_name,
               t.type_name
        FROM equipment e
        LEFT JOIN labs l ON l.id=e.lab_id
        LEFT JOIN offices o ON o.id=e.office_id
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
        'lab' => $r['location_name'],
        'type' => $r['type_name'],
        'qty' => max(1, (int)($r['qty'] ?? 1)),
        'url' => 'https://nvtibaddegama.site/equipment/index.php?itemno=' . urlencode($r['itemno'])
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
    <h1><?= $selectedIds ? 'Download Selected QR Codes' : 'Download All QR Codes' ?></h1>
    <div class="subtitle">NVTI Baddegama Equipment Asset Identification</div>

    <div class="summary">
        <strong><?= count($items) ?></strong> equipment record(s) <?= $selectedIds ? 'selected for download.' : 'found for the current search/filter.' ?>
        <br>
        Each QR will be created as a sticker image containing Asset ID, equipment, lab and quantity.
    </div>

    <?php if ($items): ?>
        <button id="downloadBtn" class="download" onclick="downloadAllQR()">
            Download <?= $selectedIds ? 'Selected QR' : 'All QR' ?>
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
    const c=document.createElement('canvas');
    c.width=600; c.height=760;
    const x=c.getContext('2d');

    x.fillStyle='#fff';
    x.fillRect(0,0,600,760);

    x.strokeStyle='#d7dee8';
    x.lineWidth=3;
    x.strokeRect(8,8,584,744);

    x.textAlign='center';

    x.fillStyle='#0f2748';
    x.font='bold 25px Arial';
    x.fillText('NATIONAL VOCATIONAL TRAINING INSTITUTE',300,48);

    x.fillStyle='#64748b';
    x.font='bold 17px Arial';
    x.fillText('NVTI BADDEGAMA',300,76);

    x.font='15px Arial';
    x.fillText('EQUIPMENT ASSET IDENTIFICATION',300,101);

    x.fillStyle='#0f2748';
    x.font='bold 30px Arial';
    x.fillText(item.itemno,300,145);

    x.drawImage(qrCanvas,100,170,400,400);

    x.fillStyle='#172b4d';
    x.font='bold 22px Arial';

    let d=String(item.description||'');
    if(d.length>36)d=d.substring(0,36)+'...';
    x.fillText(d,300,615);

    x.fillStyle='#64748b';
    x.font='17px Arial';

    let lt=item.lab+' • '+item.type;
    if(lt.length>58)lt=lt.substring(0,58)+'...';
    x.fillText(lt,300,645);

    x.fillStyle='#087f5b';
    x.font='bold 18px Arial';
    x.fillText('Quantity: '+String(item.qty).padStart(2,'0'),300,680);

    x.fillStyle='#94a3b8';
    x.font='12px Arial';
    x.fillText('Scan QR to view equipment information',300,716);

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
