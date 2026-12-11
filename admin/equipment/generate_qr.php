<?php $pageTitle='Generate QR'; require 'include/header.php'; $id=(int)($_GET['id']??0);$s=$con->prepare('SELECT e.*,l.lab_name,t.type_name FROM equipment e JOIN labs l ON l.id=e.lab_id JOIN equipment_types t ON t.id=e.equipment_type_id WHERE e.id=?');$s->bind_param('i',$id);$s->execute();$e=$s->get_result()->fetch_assoc();if(!$e){die('Equipment not found.');}$url='https://nvtibaddegama.site/equipment/?itemno='.urlencode($e['itemno']); ?>
<div class="max-w-lg mx-auto"><div class="bg-white rounded-2xl shadow-xl p-6 text-center"><div class="text-sm font-bold text-blue-800">NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA</div><div class="text-xs font-bold text-slate-500 mt-1">EQUIPMENT ASSET IDENTIFICATION</div><div class="text-2xl font-extrabold text-slate-900 mt-4"><?= htmlspecialchars($e['itemno']) ?></div><div id="qrcode" class="flex justify-center my-5"></div><div class="font-bold text-slate-700"><?= htmlspecialchars($e['description_model']) ?></div><div class="text-sm text-slate-500"><?= htmlspecialchars($e['lab_name']) ?> • <?= htmlspecialchars($e['type_name']) ?></div><div class="text-xs text-slate-400 mt-3 break-all"><?= htmlspecialchars($url) ?></div><div class="flex justify-center gap-2 mt-6 no-print"><button onclick="downloadSticker()" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Download Sticker PNG</button><button onclick="window.print()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg">Print Sticker</button><a href="manage_equipment.php" class="bg-slate-200 px-4 py-2 rounded-lg">Back</a></div></div></div><script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script><script>
const url=<?= json_encode($url) ?>, itemNo=<?= json_encode($e['itemno']) ?>,
description=<?= json_encode($e['description_model']) ?>,
labName=<?= json_encode($e['lab_name']) ?>, typeName=<?= json_encode($e['type_name']) ?>;

new QRCode(document.getElementById('qrcode'),{text:url,width:220,height:220,colorDark:'#000',colorLight:'#fff',correctLevel:QRCode.CorrectLevel.H});

function setFitFont(ctx,text,maxWidth,start,min,weight){
  let s=start;
  while(s>min){ctx.font=weight+' '+s+'px Arial'; if(ctx.measureText(text).width<=maxWidth) break; s-=2;}
}
function downloadSticker(){
  const qr=document.querySelector('#qrcode canvas')||document.querySelector('#qrcode img');
  if(!qr){alert('QR code is loading. Please try again.');return;}
  const c=document.createElement('canvas'); c.width=1000;c.height=1200;
  const x=c.getContext('2d'); x.fillStyle='#fff';x.fillRect(0,0,1000,1200);
  x.strokeStyle='#d8dee8';x.lineWidth=4;x.strokeRect(18,18,964,1164);
  x.textAlign='center';x.textBaseline='middle';x.fillStyle='#0f2748';
  setFitFont(x,itemNo,900,72,40,'800');x.fillText(itemNo,500,105);
  x.imageSmoothingEnabled=false;x.drawImage(qr,150,180,700,700);
  x.fillStyle='#263b59';setFitFont(x,description||'-',880,48,28,'700');x.fillText(description||'-',500,965);
  const info=labName+' • '+typeName;x.fillStyle='#64748b';setFitFont(x,info,900,32,22,'400');x.fillText(info,500,1040);
  x.fillStyle='#94a3b8';x.font='20px Arial';x.fillText('NVTI Baddegama • Equipment Asset Identification',500,1135);
  const link=document.createElement('a');link.download=itemNo+'-Sticker.png';link.href=c.toDataURL('image/png');link.click();
}
</script><style>@media print{body{background:#fff}.no-print{display:none!important}.max-w-lg{max-width:100%!important}.shadow-xl{box-shadow:none!important}}</style>
<?php require 'include/footer.php'; ?>
