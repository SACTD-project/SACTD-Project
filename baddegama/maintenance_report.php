<?php
$pageTitle = 'Maintenance Report';
require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);
if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function mr_h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function mr_n($v) {
    return number_format((int)$v);
}
function mr_money($v) {
    return number_format((float)$v, 2);
}

$summary = array(
    'maintenance_records'=>0,
    'under_maintenance'=>0,
    'damaged'=>0,
    'missing'=>0,
    'disposed'=>0,
    'maintenance_cost'=>0
);

$result = $con->query("
    SELECT
        COALESCE(SUM(status='Under Maintenance'),0) AS under_maintenance,
        COALESCE(SUM(status='Damaged'),0) AS damaged,
        COALESCE(SUM(status='Missing'),0) AS missing,
        COALESCE(SUM(status='Disposed'),0) AS disposed
    FROM equipment
");
if ($result && ($r=$result->fetch_assoc())) {
    $summary['under_maintenance']=(int)$r['under_maintenance'];
    $summary['damaged']=(int)$r['damaged'];
    $summary['missing']=(int)$r['missing'];
    $summary['disposed']=(int)$r['disposed'];
}

$historyRows=array();
$result=$con->query("
    SELECT em.status, COUNT(*) AS record_count
    FROM equipment_maintenance em
    GROUP BY em.status
    ORDER BY record_count DESC, em.status ASC
");
if($result){
    while($r=$result->fetch_assoc()){
        $historyRows[]=$r;
        $summary['maintenance_records']+=(int)$r['record_count'];
    }
}

$costResult=$con->query("SELECT COALESCE(SUM(maintenance_cost),0) AS total_cost FROM equipment_maintenance");
if($costResult && ($cr=$costResult->fetch_assoc())) {
    $summary['maintenance_cost']=(float)$cr['total_cost'];
}

$currentRows=array();
$result=$con->query("
    SELECT e.itemno,e.description_model,e.ib_no,e.serial_no,e.location,e.status,
           l.lab_name,t.type_name
    FROM equipment e
    JOIN labs l ON l.id=e.lab_id
    JOIN equipment_types t ON t.id=e.equipment_type_id
    WHERE e.status IN ('Under Maintenance','Damaged')
    ORDER BY FIELD(e.status,'Under Maintenance','Damaged'),l.lab_name,e.itemno
");
if($result){
    while($r=$result->fetch_assoc()) $currentRows[]=$r;
}

$labRows=array();
$result=$con->query("
    SELECT l.lab_name,l.lab_code,
           COALESCE(SUM(e.status='Under Maintenance'),0) AS maintenance_count,
           COALESCE(SUM(e.status='Damaged'),0) AS damaged_count,
           COALESCE(SUM(e.status='Missing'),0) AS missing_count
    FROM labs l
    LEFT JOIN equipment e ON e.lab_id=l.id
    WHERE l.status='Active'
    GROUP BY l.id,l.lab_name,l.lab_code
    HAVING maintenance_count>0 OR damaged_count>0 OR missing_count>0
    ORDER BY l.lab_name
");
if($result){
    while($r=$result->fetch_assoc()) $labRows[]=$r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Maintenance Report</title>
<style>
@page{size:A4 landscape;margin:10mm 9mm 12mm}
*{box-sizing:border-box}html,body{margin:0;padding:0}
body{font-family:Arial,Helvetica,sans-serif;background:#f3f6f9;color:#1f2937;font-size:9px}
.report{max-width:1450px;margin:18px auto;background:#fff;padding:22px 24px 18px}
.header{border-bottom:2px solid #0f2748;padding-bottom:8px;margin-bottom:8px}
.header-row{display:flex;justify-content:space-between;align-items:flex-start;gap:18px}
.kicker{color:#0f2748;font-size:8px;font-weight:900;letter-spacing:1.1px;text-transform:uppercase}
.title{color:#0f2748;font-size:20px;font-weight:900;margin:4px 0 2px}
.subtitle{color:#475569;font-size:8px;margin:0}
.date-box{min-width:125px;border:1px solid #cbd5e1;background:#f8fafc;border-radius:6px;padding:7px 10px;text-align:center}
.date-box span{display:block;color:#64748b;font-size:6px;text-transform:uppercase;font-weight:800}
.date-box strong{display:block;color:#0f2748;font-size:9px;margin-top:3px}
.meta{display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #d7dee8;background:#f8fafc;margin-bottom:8px}
.meta-item{padding:6px 8px;border-right:1px solid #d7dee8}.meta-item:last-child{border-right:0}
.meta-item span{display:block;color:#64748b;font-size:6px;text-transform:uppercase;font-weight:800}
.meta-item strong{display:block;color:#334155;font-size:7.5px;margin-top:2px}
.summary{display:grid;grid-template-columns:repeat(5,1fr);gap:5px;margin-bottom:8px}
.summary-card{border:1px solid #d7dee8;border-radius:5px;padding:6px;background:#fff}
.summary-card span{display:block;color:#64748b;font-size:6px;text-transform:uppercase;font-weight:800}
.summary-card strong{display:block;color:#0f2748;font-size:14px;margin-top:2px}
.warning strong{color:#d97706}.danger strong{color:#dc2626}.purple strong{color:#7c3aed}
.section{border:1px solid #d7dee8;margin-bottom:8px;background:#fff}
.section-head{padding:6px 8px;background:#f8fafc;border-bottom:1px solid #d7dee8}
.section-head h2{margin:0;color:#0f2748;font-size:11px;font-weight:900}
.section-head p{margin:2px 0 0;color:#64748b;font-size:6.5px}
table{width:100%;border-collapse:collapse;table-layout:fixed}
th{background:#0f2748;color:#fff;border:1px solid #0f2748;padding:5px 4px;font-size:6.8px;text-align:left}
td{border:1px solid #cbd5e1;padding:4px;font-size:6.8px;color:#334155;vertical-align:top;overflow-wrap:anywhere}
tbody tr:nth-child(even) td{background:#f8fafc}.center{text-align:center}
.status-damaged{color:#dc2626;font-weight:800}.status-maintenance{color:#d97706;font-weight:800}
.two-column{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.note{padding:7px 8px;color:#334155;font-size:7px;line-height:1.5}
.signatures{display:grid;grid-template-columns:repeat(3,1fr);gap:15mm;padding:9mm 8px 6mm}
.signature{border-top:1px solid #334155;padding-top:5px;min-height:20mm;font-size:7px;color:#334155;line-height:1.45}
.footer{border-top:1px solid #cbd5e1;padding-top:5px;display:flex;justify-content:space-between;color:#64748b;font-size:6px}
.print-control{text-align:center;margin:15px}.print-control button{background:#0f2748;color:#fff;border:0;padding:10px 18px;border-radius:6px;font-weight:800;cursor:pointer}
@media print{body{background:#fff}.report{max-width:none;margin:0;padding:0}.print-control{display:none}.meta,.summary{margin-bottom:6px}.section{margin-bottom:6px}thead{display:table-header-group}tr{break-inside:avoid;page-break-inside:avoid}.closing{break-inside:avoid;page-break-inside:avoid}}
</style>
</head>
<body>
<div class="report">

<div class="header">
<div class="header-row">
<div>
<div class="kicker">National Vocational Training Institute – Baddegama</div>
<div class="title">Maintenance Report</div>
<p class="subtitle">Official administrative report for maintenance review and follow-up</p>
</div>
<div class="date-box"><span>Report Date</span><strong><?=mr_h(date('d F Y'))?></strong></div>
</div>
</div>

<div class="meta">
<div class="meta-item"><span>Document</span><strong>Maintenance Report</strong></div>
<div class="meta-item"><span>Purpose</span><strong>Maintenance Status, Follow-up &amp; Management Review</strong></div>
<div class="meta-item"><span>Source</span><strong>Live Equipment Management System Records</strong></div>
</div>

<div class="summary">
<div class="summary-card"><span>Maintenance Records</span><strong><?=mr_n($summary['maintenance_records'])?></strong></div>
<div class="summary-card"><span>Total Maintenance Cost</span><strong>LKR <?=mr_money($summary['maintenance_cost'])?></strong></div>
<div class="summary-card warning"><span>Under Maintenance</span><strong><?=mr_n($summary['under_maintenance'])?></strong></div>
<div class="summary-card danger"><span>Damaged</span><strong><?=mr_n($summary['damaged'])?></strong></div>
<div class="summary-card purple"><span>Missing</span><strong><?=mr_n($summary['missing'])?></strong></div>
<div class="summary-card"><span>Disposed</span><strong><?=mr_n($summary['disposed'])?></strong></div>
</div>

<section class="section">
<div class="section-head"><h2>1. Maintenance History by Status</h2><p>Recorded maintenance activity in the equipment maintenance register</p></div>
<table><thead><tr><th style="width:8%">#</th><th>Maintenance Status</th><th style="width:25%">Records</th></tr></thead><tbody>
<?php if($historyRows): foreach($historyRows as $i=>$r): ?>
<tr><td><?=$i+1?></td><td><?=mr_h($r['status'] ?: 'Not specified')?></td><td class="center"><?=mr_n($r['record_count'])?></td></tr>
<?php endforeach; else: ?>
<tr><td colspan="3" class="center">No maintenance history records available.</td></tr>
<?php endif; ?>
</tbody></table>
</section>

<section class="section">
<div class="section-head"><h2>2. Current Maintenance / Damaged Equipment</h2><p>Equipment currently requiring repair, technical attention or follow-up</p></div>
<table><thead><tr>
<th style="width:12%">Item No</th><th style="width:20%">Laboratory</th><th style="width:12%">Equipment Type</th>
<th style="width:20%">Description / Model</th><th style="width:10%">IB No</th><th style="width:11%">Serial No</th>
<th style="width:7%">Location</th><th style="width:8%">Status</th>
</tr></thead><tbody>
<?php if($currentRows): foreach($currentRows as $r): ?>
<tr>
<td><?=mr_h($r['itemno'])?></td><td><?=mr_h($r['lab_name'])?></td><td><?=mr_h($r['type_name'])?></td>
<td><?=mr_h($r['description_model'])?></td><td><?=mr_h($r['ib_no'])?></td><td><?=mr_h($r['serial_no'])?></td>
<td><?=mr_h($r['location'])?></td>
<td class="<?= $r['status']==='Damaged'?'status-damaged':'status-maintenance' ?>"><?=mr_h($r['status'])?></td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="8" class="center">No current maintenance or damaged equipment records found.</td></tr>
<?php endif; ?>
</tbody></table>
</section>

<div class="two-column">

<section class="section">
<div class="section-head"><h2>3. Laboratory-wise Maintenance Position</h2><p>Laboratories with current maintenance-related equipment status</p></div>
<table><thead><tr><th>Laboratory</th><th style="width:20%">Maintenance</th><th style="width:18%">Damaged</th><th style="width:18%">Missing</th></tr></thead><tbody>
<?php if($labRows): foreach($labRows as $r): ?>
<tr>
<td><strong><?=mr_h($r['lab_name'])?></strong><?php if(!empty($r['lab_code'])): ?><br><?=mr_h($r['lab_code'])?><?php endif; ?></td>
<td class="center"><?=mr_n($r['maintenance_count'])?></td>
<td class="center"><?=mr_n($r['damaged_count'])?></td>
<td class="center"><?=mr_n($r['missing_count'])?></td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="4" class="center">No laboratory maintenance issues found.</td></tr>
<?php endif; ?>
</tbody></table>
</section>

<section class="section">
<div class="section-head"><h2>4. Administrative Observation &amp; Follow-up</h2><p>For technical verification and administrative action</p></div>
<div class="note">
Equipment shown as Under Maintenance or Damaged should be technically inspected and the required repair or replacement action recorded.
Outstanding maintenance work should be followed up until the equipment status is updated in the system.
Where necessary, supporting quotations, repair reports or administrative approvals should be maintained with the relevant record.
</div>
</section>

</div>

<section class="section closing">
<div class="section-head"><h2>5. Certification &amp; Administrative Review</h2><p>Official acknowledgement, review and approval</p></div>
<div class="signatures">
<div class="signature"><strong>Prepared by / System Officer</strong><br><br>Administration / Authorized Officer<br>NVTI Baddegama Equipment Management System</div>
<div class="signature"><strong>Reviewed by / Training Officer</strong><br><br>Name: ______________________________<br>Signature: __________________________</div>
<div class="signature"><strong>Recommended / Approved by / Deputy Director</strong><br><br>Name: ______________________________<br>Signature: __________________________</div>
</div>
</section>

<div class="footer">
<span>NVTI Baddegama • Equipment Management System</span>
<span>Maintenance Report • Generated <?=mr_h(date('d F Y, h:i A'))?></span>
</div>

</div>

<div class="print-control"><button onclick="window.print()">Print / Save as PDF</button></div>

<script>
window.onload=function(){
    setTimeout(function(){window.print();},500);
};
</script>

</body>
</html>
