<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Course-wise Equipment Report
|--------------------------------------------------------------------------
| Official administrative report for:
|   Deputy Director / Training Officer
|
| Access: Administrator / authorized management positions
|--------------------------------------------------------------------------
*/

$pageTitle = 'Course-wise Equipment Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function cwr_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function cwr_num($value) {
    return number_format((int)$value);
}

/* ------------------------------------------------------------------
   Course-wise equipment / laboratory / instructor summary
   Uses the existing course -> laboratory -> equipment relationship.
   ------------------------------------------------------------------ */
$courseRows = [];

$sql = "
    SELECT
        c.course_name,
        c.course_no,
        c.nvq_level,
        l.lab_name,
        l.lab_code,
        COUNT(e.id) AS equipment_records,
        COALESCE(SUM(GREATEST(e.qty,1)),0) AS total_quantity,
        COALESCE(SUM(e.status='Active'),0) AS active_count,
        COALESCE(SUM(e.status='Under Maintenance'),0) AS maintenance_count,
        COALESCE(SUM(e.status='Damaged'),0) AS damaged_count,
        COALESCE(SUM(e.status='Missing'),0) AS missing_count,
        COALESCE(SUM(e.status='Disposed'),0) AS disposed_count,
        COUNT(DISTINCT il.staff_id) AS instructor_count
    FROM course c
    LEFT JOIN labs l
        ON l.course_no=c.course_no
       AND l.status='Active'
    LEFT JOIN equipment e
        ON e.lab_id=l.id
    LEFT JOIN instructor_labs il
        ON il.lab_id=l.id
       AND il.status='active'
    GROUP BY
        c.course_no, c.course_name, c.nvq_level,
        l.id, l.lab_name, l.lab_code
    ORDER BY c.course_name ASC, l.lab_name ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $courseRows[] = $row;
    }
}

/* ------------------------------------------------------------------
   Overall course-wise totals
   ------------------------------------------------------------------ */
$totals = [
    'courses' => 0,
    'labs' => 0,
    'records' => 0,
    'quantity' => 0,
    'active' => 0,
    'maintenance' => 0,
    'damaged' => 0,
    'missing' => 0,
    'disposed' => 0,
    'instructors' => 0
];

$courseNames = [];
$labNames = [];

foreach ($courseRows as $row) {
    $courseNames[$row['course_no']] = true;

    if (!empty($row['lab_code'])) {
        $labNames[$row['lab_code']] = true;
    }

    $totals['records'] += (int)$row['equipment_records'];
    $totals['quantity'] += (int)$row['total_quantity'];
    $totals['active'] += (int)$row['active_count'];
    $totals['maintenance'] += (int)$row['maintenance_count'];
    $totals['damaged'] += (int)$row['damaged_count'];
    $totals['missing'] += (int)$row['missing_count'];
    $totals['disposed'] += (int)$row['disposed_count'];
    $totals['instructors'] += (int)$row['instructor_count'];
}

$totals['courses'] = count($courseNames);
$totals['labs'] = count($labNames);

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
<title>NVTI Baddegama - Course-wise Equipment Report</title>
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
    grid-template-columns:repeat(8,1fr);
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
.card.teal strong{color:#0f766e}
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
    font-size:6.8px;
    text-align:left;
}
td{
    border:1px solid #cbd5e1;
    padding:4px;
    font-size:6.8px;
    color:#334155;
    vertical-align:top;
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
    .closing{break-inside:avoid;page-break-inside:avoid}
}
</style>
</head>
<body>
<div class="report">

    <div class="header">
        <div class="header-row">
            <div>
                <div class="kicker">National Vocational Training Institute – Baddegama</div>
                <div class="title">Course-wise Equipment Report</div>
                <p class="subtitle">
                    Official administrative report for Deputy Director / Training Officer
                </p>
            </div>
            <div class="date">
                <span>Report Date</span>
                <strong><?= cwr_h(date('d F Y')) ?></strong>
            </div>
        </div>
    </div>

    <div class="meta">
        <div>
            <span>Document</span>
            <strong>Course-wise Equipment Report</strong>
        </div>
        <div>
            <span>Purpose</span>
            <strong>Administrative Review &amp; Equipment Allocation</strong>
        </div>
        <div>
            <span>Source</span>
            <strong>Live Equipment Management System Records</strong>
        </div>
    </div>

    <div class="summary">
        <div class="card"><span>Courses</span><strong><?= cwr_num($totals['courses']) ?></strong></div>
        <div class="card"><span>Laboratories</span><strong><?= cwr_num($totals['labs']) ?></strong></div>
        <div class="card"><span>Equipment Records</span><strong><?= cwr_num($totals['records']) ?></strong></div>
        <div class="card teal"><span>Total Quantity</span><strong><?= cwr_num($totals['quantity']) ?></strong></div>
        <div class="card active"><span>Active</span><strong><?= cwr_num($totals['active']) ?></strong></div>
        <div class="card warning"><span>Maintenance</span><strong><?= cwr_num($totals['maintenance']) ?></strong></div>
        <div class="card danger"><span>Damaged</span><strong><?= cwr_num($totals['damaged']) ?></strong></div>
        <div class="card purple"><span>Missing</span><strong><?= cwr_num($totals['missing']) ?></strong></div>
    </div>

    <section class="section">
        <div class="section-head">
            <h2>1. Course-wise Equipment &amp; Laboratory Summary</h2>
            <p>Equipment allocation, status and instructor assignment by course and active laboratory</p>
        </div>

        <table>
            <thead>
            <tr>
                <th style="width:3.5%">#</th>
                <th style="width:18%">Course</th>
                <th style="width:8%">Course No</th>
                <th style="width:6%">NVQ</th>
                <th style="width:17%">Laboratory</th>
                <th style="width:7%">Lab Code</th>
                <th style="width:6%">Records</th>
                <th style="width:7%">Qty</th>
                <th style="width:7%">Active</th>
                <th style="width:8%">Maintenance</th>
                <th style="width:7%">Damaged</th>
                <th style="width:6%">Missing</th>
                <th style="width:7%">Instructors</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($courseRows): ?>
                <?php foreach ($courseRows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= cwr_h($row['course_name']) ?></strong></td>
                    <td><?= cwr_h($row['course_no']) ?></td>
                    <td><?= cwr_h($row['nvq_level']) ?></td>
                    <td><?= cwr_h($row['lab_name'] ?: '—') ?></td>
                    <td><?= cwr_h($row['lab_code'] ?: '—') ?></td>
                    <td class="center"><?= cwr_num($row['equipment_records']) ?></td>
                    <td class="center"><?= cwr_num($row['total_quantity']) ?></td>
                    <td class="center"><?= cwr_num($row['active_count']) ?></td>
                    <td class="center"><?= cwr_num($row['maintenance_count']) ?></td>
                    <td class="center"><?= cwr_num($row['damaged_count']) ?></td>
                    <td class="center"><?= cwr_num($row['missing_count']) ?></td>
                    <td class="center"><?= cwr_num($row['instructor_count']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="13" class="center" style="padding:12px">
                        No course or laboratory records found.
                    </td>
                </tr>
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
                <tr>
                    <th style="width:10%">#</th>
                    <th>Maintenance Status</th>
                    <th style="width:28%">Records</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($maintenanceRows): ?>
                    <?php foreach ($maintenanceRows as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= cwr_h($row['status'] ?: 'Not specified') ?></td>
                        <td class="center"><?= cwr_num($row['record_count']) ?></td>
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
                This report presents the equipment allocation and current status associated
                with courses and active laboratories in the NVTI Baddegama Equipment Management
                System as at the report date. Items shown as damaged, missing or under
                maintenance should be reviewed and appropriate follow-up action taken where necessary.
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
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Course-wise Equipment Report • Generated <?= cwr_h(date('d F Y, h:i A')) ?></span>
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
