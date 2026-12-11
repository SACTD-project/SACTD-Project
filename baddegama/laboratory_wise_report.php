<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Laboratory-wise Equipment Report
|--------------------------------------------------------------------------
| Official administrative report for:
|   Deputy Director / Training Officer
|
| Access: Administrator / authorized management positions
|--------------------------------------------------------------------------
*/

$pageTitle = 'Laboratory-wise Equipment Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function lwr_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function lwr_num($value) {
    return number_format((int)$value);
}

/* ------------------------------------------------------------------
   Laboratory-wise equipment summary
   ------------------------------------------------------------------ */
$labRows = [];

$sql = "
    SELECT
        l.lab_name,
        l.lab_code,
        COUNT(e.id) AS equipment_records,
        COALESCE(SUM(GREATEST(e.qty,1)),0) AS total_quantity,
        COALESCE(SUM(e.status='Active'),0) AS active_count,
        COALESCE(SUM(e.status='Under Maintenance'),0) AS maintenance_count,
        COALESCE(SUM(e.status='Damaged'),0) AS damaged_count,
        COALESCE(SUM(e.status='Missing'),0) AS missing_count,
        COALESCE(SUM(e.status='Disposed'),0) AS disposed_count
    FROM labs l
    LEFT JOIN equipment e ON e.lab_id=l.id
    WHERE l.status='Active'
    GROUP BY l.id, l.lab_name, l.lab_code
    ORDER BY l.lab_name ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $labRows[] = $row;
    }
}

/* Overall totals */
$totals = [
    'labs' => count($labRows),
    'records' => 0,
    'quantity' => 0,
    'active' => 0,
    'maintenance' => 0,
    'damaged' => 0,
    'missing' => 0,
    'disposed' => 0
];

foreach ($labRows as $row) {
    $totals['records'] += (int)$row['equipment_records'];
    $totals['quantity'] += (int)$row['total_quantity'];
    $totals['active'] += (int)$row['active_count'];
    $totals['maintenance'] += (int)$row['maintenance_count'];
    $totals['damaged'] += (int)$row['damaged_count'];
    $totals['missing'] += (int)$row['missing_count'];
    $totals['disposed'] += (int)$row['disposed_count'];
}

/* Maintenance overview */
$maintenanceRows = [];
$maintenanceSql = "
    SELECT em.status, COUNT(*) AS record_count
    FROM equipment_maintenance em
    GROUP BY em.status
    ORDER BY record_count DESC, em.status ASC
";
if ($maintenanceResult = $con->query($maintenanceSql)) {
    while ($row = $maintenanceResult->fetch_assoc()) {
        $maintenanceRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Laboratory-wise Equipment Report</title>
<style>
@page{size:A4 landscape;margin:10mm 9mm 12mm 9mm}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{
    font-family:Arial,Helvetica,sans-serif;
    color:#1f2937;
    background:#f3f6f9;
    font-size:9px;
}
.report{
    max-width:1450px;
    margin:18px auto;
    background:#fff;
    padding:22px 24px 18px;
}
.header{
    border-bottom:2px solid #0f2748;
    padding-bottom:8px;
    margin-bottom:8px;
}
.header-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:18px;
}
.kicker{
    color:#0f2748;
    font-size:8px;
    font-weight:900;
    letter-spacing:1.1px;
    text-transform:uppercase;
}
.title{
    color:#0f2748;
    font-size:20px;
    font-weight:900;
    margin:4px 0 2px;
}
.subtitle{color:#475569;font-size:8px;margin:0}
.date{
    min-width:125px;
    border:1px solid #cbd5e1;
    background:#f8fafc;
    border-radius:6px;
    padding:7px 10px;
    text-align:center;
}
.date span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.date strong{display:block;color:#0f2748;font-size:9px;margin-top:3px}
.meta{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    border:1px solid #d7dee8;
    background:#f8fafc;
    margin-bottom:8px;
}
.meta div{padding:6px 8px;border-right:1px solid #d7dee8}
.meta div:last-child{border-right:0}
.meta span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.meta strong{display:block;color:#334155;font-size:7.5px;margin-top:2px}
.summary{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:5px;
    margin-bottom:8px;
}
.card{
    border:1px solid #d7dee8;
    border-radius:5px;
    padding:6px;
    background:#fff;
}
.card span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.card strong{display:block;color:#0f2748;font-size:14px;margin-top:2px}
.card.active strong{color:#047857}
.card.warning strong{color:#d97706}
.card.danger strong{color:#dc2626}
.card.purple strong{color:#7c3aed}
.section{
    border:1px solid #d7dee8;
    margin-bottom:8px;
}
.section-head{
    padding:6px 8px;
    background:#f8fafc;
    border-bottom:1px solid #d7dee8;
}
.section-head h2{
    margin:0;
    color:#0f2748;
    font-size:11px;
    font-weight:900;
}
.section-head p{margin:2px 0 0;color:#64748b;font-size:6.5px}
table{width:100%;border-collapse:collapse;table-layout:fixed}
th{
    background:#0f2748;
    color:#fff;
    border:1px solid #0f2748;
    padding:5px 4px;
    font-size:7px;
    text-align:left;
}
td{
    border:1px solid #cbd5e1;
    padding:4px;
    font-size:7px;
    color:#334155;
}
tbody tr:nth-child(even) td{background:#f8fafc}
.center{text-align:center}
.note{
    padding:7px 8px;
    color:#334155;
    font-size:7px;
    line-height:1.45;
}
.closing-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
}
.signatures{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15mm;
    padding:9mm 8px 6mm;
}
.signature{
    border-top:1px solid #334155;
    padding-top:5px;
    min-height:20mm;
    font-size:7px;
    color:#334155;
    line-height:1.45;
}
.footer{
    border-top:1px solid #cbd5e1;
    padding-top:5px;
    display:flex;
    justify-content:space-between;
    color:#64748b;
    font-size:6px;
}
.no-print{text-align:center;margin:15px}
.no-print button{
    background:#0f2748;color:#fff;border:0;padding:10px 18px;
    border-radius:6px;font-weight:800;cursor:pointer
}
@media print{
    body{background:#fff}
    .report{max-width:none;margin:0;padding:0}
    .no-print{display:none}
    .header{margin-bottom:6px}
    .meta{margin-bottom:6px}
    .summary{margin-bottom:6px}
    .section{margin-bottom:6px}
    thead{display:table-header-group}
    tr{break-inside:avoid;page-break-inside:avoid}
    .section.closing{break-inside:avoid;page-break-inside:avoid}
}
</style>
</head>
<body>
<div class="report">

    <div class="header">
        <div class="header-row">
            <div>
                <div class="kicker">National Vocational Training Institute – Baddegama</div>
                <div class="title">Laboratory-wise Equipment Report</div>
                <p class="subtitle">
                    Official administrative report for Deputy Director / Training Officer
                </p>
            </div>
            <div class="date">
                <span>Report Date</span>
                <strong><?= lwr_h(date('d F Y')) ?></strong>
            </div>
        </div>
    </div>

    <div class="meta">
        <div>
            <span>Document</span>
            <strong>Laboratory-wise Equipment Report</strong>
        </div>
        <div>
            <span>Purpose</span>
            <strong>Administrative Review &amp; Equipment Verification</strong>
        </div>
        <div>
            <span>Source</span>
            <strong>Live Equipment Management System Records</strong>
        </div>
    </div>

    <div class="summary">
        <div class="card"><span>Active Laboratories</span><strong><?= lwr_num($totals['labs']) ?></strong></div>
        <div class="card"><span>Equipment Records</span><strong><?= lwr_num($totals['records']) ?></strong></div>
        <div class="card"><span>Total Quantity</span><strong><?= lwr_num($totals['quantity']) ?></strong></div>
        <div class="card active"><span>Active</span><strong><?= lwr_num($totals['active']) ?></strong></div>
        <div class="card warning"><span>Maintenance</span><strong><?= lwr_num($totals['maintenance']) ?></strong></div>
        <div class="card danger"><span>Damaged</span><strong><?= lwr_num($totals['damaged']) ?></strong></div>
        <div class="card purple"><span>Missing</span><strong><?= lwr_num($totals['missing']) ?></strong></div>
    </div>

    <section class="section">
        <div class="section-head">
            <h2>1. Laboratory-wise Equipment Status</h2>
            <p>Equipment totals and current status breakdown for each active laboratory</p>
        </div>
        <table>
            <thead>
            <tr>
                <th style="width:4%">#</th>
                <th style="width:25%">Laboratory</th>
                <th style="width:9%">Lab Code</th>
                <th style="width:10%">Records</th>
                <th style="width:10%">Quantity</th>
                <th style="width:10%">Active</th>
                <th style="width:11%">Maintenance</th>
                <th style="width:9%">Damaged</th>
                <th style="width:8%">Missing</th>
                <th style="width:8%">Disposed</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($labRows): ?>
                <?php foreach ($labRows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= lwr_h($row['lab_name']) ?></strong></td>
                    <td><?= lwr_h($row['lab_code']) ?></td>
                    <td class="center"><?= lwr_num($row['equipment_records']) ?></td>
                    <td class="center"><?= lwr_num($row['total_quantity']) ?></td>
                    <td class="center"><?= lwr_num($row['active_count']) ?></td>
                    <td class="center"><?= lwr_num($row['maintenance_count']) ?></td>
                    <td class="center"><?= lwr_num($row['damaged_count']) ?></td>
                    <td class="center"><?= lwr_num($row['missing_count']) ?></td>
                    <td class="center"><?= lwr_num($row['disposed_count']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="10" class="center" style="padding:12px">No active laboratories found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

    <div class="closing-grid">
        <section class="section">
            <div class="section-head">
                <h2>2. Maintenance Overview</h2>
                <p>Recorded maintenance activity by status</p>
            </div>
            <table>
                <thead>
                <tr><th style="width:8%">#</th><th>Maintenance Status</th><th style="width:25%">Records</th></tr>
                </thead>
                <tbody>
                <?php if ($maintenanceRows): ?>
                    <?php foreach ($maintenanceRows as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= lwr_h($row['status'] ?: 'Not specified') ?></td>
                        <td class="center"><?= lwr_num($row['record_count']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="center">No maintenance records available.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>3. Administrative Observation</h2>
                <p>For review and necessary administrative action</p>
            </div>
            <div class="note">
                This report presents the current equipment distribution and status by active
                laboratory in the NVTI Baddegama Equipment Management System as at the report date.
                Items shown as damaged, missing or under maintenance should be reviewed and
                appropriate follow-up action taken where necessary.
            </div>
        </section>
    </div>

    <section class="section closing">
        <div class="section-head">
            <h2>4. Certification &amp; Administrative Review</h2>
            <p>Official acknowledgement, review and approval</p>
        </div>
        <div class="signatures">
            <div class="signature">
                <strong>Prepared by / System Officer</strong><br><br>
                Administration / Authorized Officer<br>
                NVTI Baddegama Equipment Management System
            </div>
            <div class="signature">
                <strong>Reviewed by / Training Officer</strong><br><br>
                Name: ______________________________<br>
                Signature: __________________________
            </div>
            <div class="signature">
                <strong>Recommended / Approved by / Deputy Director</strong><br><br>
                Name: ______________________________<br>
                Signature: __________________________
            </div>
        </div>
    </section>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Asset Management System</span>
        <span>Laboratory-wise Equipment Report • Generated <?= lwr_h(date('d F Y, h:i A')) ?></span>
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<script>
window.onload = function () {
    setTimeout(function () { window.print(); }, 500);
};
</script>
</body>
</html>
<?php
?>
