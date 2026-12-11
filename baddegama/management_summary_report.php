<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Management Summary Report
|--------------------------------------------------------------------------
| Official administrative report for:
|   Deputy Director / Training Officer
|
| Access: Administrator / authorized management positions
|--------------------------------------------------------------------------
*/

$pageTitle = 'Management Summary Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function rpt_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rpt_num($value) {
    return number_format((int)$value);
}

function rpt_query_value($con, $sql, $field) {
    $result = $con->query($sql);
    if (!$result) return 0;
    $row = $result->fetch_assoc();
    return (int)($row[$field] ?? 0);
}

/* ------------------------------------------------------------------
   Main equipment summary
   ------------------------------------------------------------------ */
$summary = [
    'records'    => 0,
    'quantity'   => 0,
    'active'     => 0,
    'maintenance'=> 0,
    'damaged'    => 0,
    'missing'    => 0,
    'disposed'   => 0,
    'labs'       => 0,
    'types'      => 0,
    'maintenance_records' => 0
];

$summarySql = "
    SELECT
        COUNT(*) AS records,
        COALESCE(SUM(GREATEST(qty,1)),0) AS quantity,
        COALESCE(SUM(status='Active'),0) AS active,
        COALESCE(SUM(status='Under Maintenance'),0) AS maintenance,
        COALESCE(SUM(status='Damaged'),0) AS damaged,
        COALESCE(SUM(status='Missing'),0) AS missing,
        COALESCE(SUM(status='Disposed'),0) AS disposed
    FROM equipment
";

if ($result = $con->query($summarySql)) {
    $row = $result->fetch_assoc();
    $summary['records'] = (int)($row['records'] ?? 0);
    $summary['quantity'] = (int)($row['quantity'] ?? 0);
    $summary['active'] = (int)($row['active'] ?? 0);
    $summary['maintenance'] = (int)($row['maintenance'] ?? 0);
    $summary['damaged'] = (int)($row['damaged'] ?? 0);
    $summary['missing'] = (int)($row['missing'] ?? 0);
    $summary['disposed'] = (int)($row['disposed'] ?? 0);
}

$summary['labs'] = rpt_query_value(
    $con,
    "SELECT COUNT(*) AS c FROM labs WHERE status='Active'",
    'c'
);

$summary['types'] = rpt_query_value(
    $con,
    "SELECT COUNT(*) AS c FROM equipment_types WHERE status='Active'",
    'c'
);

$summary['maintenance_records'] = rpt_query_value(
    $con,
    "SELECT COUNT(*) AS c FROM equipment_maintenance",
    'c'
);

/* ------------------------------------------------------------------
   Laboratory-wise summary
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
        COALESCE(SUM(e.status='Missing'),0) AS missing_count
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

/* ------------------------------------------------------------------
   Equipment-type summary
   ------------------------------------------------------------------ */
$typeRows = [];

$sql = "
    SELECT
        t.type_name,
        t.type_code,
        COUNT(e.id) AS equipment_records,
        COALESCE(SUM(GREATEST(e.qty,1)),0) AS total_quantity
    FROM equipment_types t
    LEFT JOIN equipment e ON e.equipment_type_id=t.id
    WHERE t.status='Active'
    GROUP BY t.id, t.type_name, t.type_code
    ORDER BY t.type_name ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $typeRows[] = $row;
    }
}

/* ------------------------------------------------------------------
   Course / laboratory / instructor assignment summary
   ------------------------------------------------------------------ */
$assignmentRows = [];

$sql = "
    SELECT
        c.course_name,
        c.course_no,
        c.nvq_level,
        l.lab_name,
        l.lab_code,
        COUNT(DISTINCT il.staff_id) AS instructor_count
    FROM course c
    LEFT JOIN labs l
        ON l.course_no=c.course_no
       AND l.status='Active'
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
        $assignmentRows[] = $row;
    }
}

/* ------------------------------------------------------------------
   Maintenance overview
   ------------------------------------------------------------------ */
$maintenanceRows = [];

$sql = "
    SELECT
        em.status,
        COUNT(*) AS record_count
    FROM equipment_maintenance em
    GROUP BY em.status
    ORDER BY record_count DESC, em.status ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $maintenanceRows[] = $row;
    }
}

$printMode = isset($_GET['print']) && $_GET['print'] === '1';

require 'include/header.php';
?>

<style>
body{background:#f1f5f9!important}
.rpt-page{max-width:1450px;margin:0 auto;padding-bottom:30px}
.rpt-hero{background:linear-gradient(135deg,#0f2748,#1e5b8f);color:#fff;border-radius:18px;padding:25px 28px;margin-bottom:16px;box-shadow:0 8px 25px rgba(15,39,72,.13)}
.rpt-hero-row{display:flex;justify-content:space-between;align-items:center;gap:20px}
.rpt-kicker{font-size:10px;text-transform:uppercase;letter-spacing:1.4px;color:#bfdbfe;font-weight:800}
.rpt-title{font-size:28px;font-weight:900;margin:5px 0}
.rpt-sub{font-size:12px;color:#dbeafe;margin:0}
.rpt-date{border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);border-radius:12px;padding:12px 20px;text-align:center;min-width:170px}
.rpt-date small{display:block;font-size:8px;color:#bfdbfe;text-transform:uppercase}
.rpt-date strong{display:block;margin-top:4px;font-size:13px}
.rpt-toolbar{background:#fff;border:1px solid #dbe3ec;border-radius:13px;padding:13px 15px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:10px}
.rpt-actions{display:flex;gap:8px;flex-wrap:wrap}
.rpt-btn{display:inline-flex;align-items:center;justify-content:center;padding:9px 14px;border-radius:8px;text-decoration:none;font-size:11px;font-weight:800}
.rpt-btn-primary{background:#0f2748;color:#fff}
.rpt-btn-green{background:#047857;color:#fff}
.rpt-btn-light{background:#e2e8f0;color:#334155}
.rpt-section{background:#fff;border:1px solid #dbe3ec;border-radius:13px;margin-bottom:14px;overflow:hidden}
.rpt-section-head{padding:14px 17px;border-bottom:1px solid #e2e8f0}
.rpt-section-head h2{margin:0;color:#0f2748;font-size:17px;font-weight:900}
.rpt-section-head p{margin:3px 0 0;color:#64748b;font-size:10px}
.rpt-cards{display:grid;grid-template-columns:repeat(7,1fr);gap:9px;padding:14px}
.rpt-card{border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc}
.rpt-label{font-size:8px;text-transform:uppercase;color:#64748b;font-weight:800}
.rpt-value{font-size:22px;font-weight:900;color:#0f2748;margin-top:3px}
.rpt-active .rpt-value{color:#047857}
.rpt-danger .rpt-value{color:#dc2626}
.rpt-warning .rpt-value{color:#d97706}
.rpt-purple .rpt-value{color:#7c3aed}
.rpt-table-wrap{overflow-x:auto}
.rpt-table{width:100%;border-collapse:collapse;min-width:750px}
.rpt-table th{background:#0f2748;color:#fff;font-size:9px;text-align:left;padding:8px}
.rpt-table td{font-size:9px;color:#334155;padding:8px;border-bottom:1px solid #e8edf3;vertical-align:top}
.rpt-table tbody tr:nth-child(even){background:#f8fafc}
.rpt-center{text-align:center}
.rpt-note{padding:14px 17px;color:#475569;font-size:10px;line-height:1.55}
.rpt-signatures{display:grid;grid-template-columns:1fr 1fr;gap:45px;padding:28px 25px 20px}
.rpt-sign{border-top:1px solid #334155;padding-top:8px;font-size:10px;color:#334155;min-height:65px}
.rpt-footer{text-align:center;color:#64748b;font-size:8px;padding:12px}
@media(max-width:1050px){.rpt-cards{grid-template-columns:repeat(4,1fr)}}
@media(max-width:650px){.rpt-hero-row{flex-direction:column;align-items:flex-start}.rpt-cards{grid-template-columns:repeat(2,1fr)}.rpt-signatures{grid-template-columns:1fr;gap:25px}.rpt-toolbar{align-items:flex-start;flex-direction:column}}
@media print{
    @page{size:A4 landscape;margin:9mm}
    body{background:#fff!important}
    nav,.rpt-toolbar{display:none!important}
    .rpt-page{max-width:none;padding:0}
    .rpt-hero{background:#fff!important;color:#000;border-radius:0;box-shadow:none;border-bottom:2px solid #0f2748;padding:0 0 9px}
    .rpt-kicker,.rpt-sub,.rpt-date small{color:#475569!important}
    .rpt-title,.rpt-date strong{color:#0f2748!important}
    .rpt-date{border:0;background:transparent;padding:0;min-width:0}
    .rpt-section{border:0;box-shadow:none;break-inside:avoid}
    .rpt-cards{grid-template-columns:repeat(7,1fr);padding:8px 0}
    .rpt-card{padding:8px}
    .rpt-value{font-size:17px}
    .rpt-table th{font-size:7px;padding:5px}
    .rpt-table td{font-size:7px;padding:5px}
    .rpt-section-head{padding:8px 0}
    .rpt-note{padding:8px 0}
    .rpt-signatures{padding:18px 0}
    .rpt-footer{padding:7px 0}
}
</style>

<div class="rpt-page">

<section class="rpt-hero">
    <div class="rpt-hero-row">
        <div>
            <div class="rpt-kicker">National Vocational Training Institute – Baddegama</div>
            <div class="rpt-title">Equipment Management Summary Report</div>
            <p class="rpt-sub">
                Official administrative report for Deputy Director / Training Officer
            </p>
        </div>
        <div class="rpt-date">
            <small>Report Date</small>
            <strong><?= rpt_h(date('d F Y')) ?></strong>
        </div>
    </div>
</section>

<div class="rpt-toolbar">
    <div>
        <strong>Management Summary</strong><br>
        <span style="font-size:10px;color:#64748b">
            Prepared from the live Equipment Management System records.
        </span>
    </div>
    <div class="rpt-actions">
        <a href="reports.php?print=1" target="_blank" class="rpt-btn rpt-btn-primary">🖨 Print Official Report</a>
        <a href="reports_center.php" class="rpt-btn rpt-btn-light">← Reports Center</a>
    </div>
</div>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>1. Executive Summary</h2>
        <p>Current overall equipment and system position</p>
    </div>

    <div class="rpt-cards">
        <div class="rpt-card"><div class="rpt-label">Equipment Records</div><div class="rpt-value"><?= rpt_num($summary['records']) ?></div></div>
        <div class="rpt-card"><div class="rpt-label">Total Quantity</div><div class="rpt-value"><?= rpt_num($summary['quantity']) ?></div></div>
        <div class="rpt-card rpt-active"><div class="rpt-label">Active</div><div class="rpt-value"><?= rpt_num($summary['active']) ?></div></div>
        <div class="rpt-card rpt-warning"><div class="rpt-label">Maintenance</div><div class="rpt-value"><?= rpt_num($summary['maintenance']) ?></div></div>
        <div class="rpt-card rpt-danger"><div class="rpt-label">Damaged</div><div class="rpt-value"><?= rpt_num($summary['damaged']) ?></div></div>
        <div class="rpt-card rpt-purple"><div class="rpt-label">Missing</div><div class="rpt-value"><?= rpt_num($summary['missing']) ?></div></div>
        <div class="rpt-card"><div class="rpt-label">Disposed</div><div class="rpt-value"><?= rpt_num($summary['disposed']) ?></div></div>
    </div>

    <div class="rpt-note">
        <strong>System coverage:</strong>
        <?= rpt_num($summary['labs']) ?> active laboratories,
        <?= rpt_num($summary['types']) ?> active equipment types and
        <?= rpt_num($summary['maintenance_records']) ?> recorded maintenance entries are currently represented in the system.
    </div>
</section>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>2. Laboratory-wise Equipment Summary</h2>
        <p>Equipment records and current status by laboratory</p>
    </div>

    <div class="rpt-table-wrap">
        <table class="rpt-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Laboratory</th>
                <th>Code</th>
                <th>Records</th>
                <th>Quantity</th>
                <th>Active</th>
                <th>Maintenance</th>
                <th>Damaged</th>
                <th>Missing</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($labRows as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= rpt_h($row['lab_name']) ?></strong></td>
                <td><?= rpt_h($row['lab_code']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['equipment_records']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['total_quantity']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['active_count']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['maintenance_count']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['damaged_count']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['missing_count']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>3. Equipment Type Summary</h2>
        <p>Distribution of equipment by category</p>
    </div>

    <div class="rpt-table-wrap">
        <table class="rpt-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Equipment Type</th>
                <th>Code</th>
                <th>Records</th>
                <th>Total Quantity</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($typeRows as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= rpt_h($row['type_name']) ?></strong></td>
                <td><?= rpt_h($row['type_code']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['equipment_records']) ?></td>
                <td class="rpt-center"><?= rpt_num($row['total_quantity']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>4. Course / Laboratory / Instructor Assignment</h2>
        <p>Current public assignment structure maintained in the system</p>
    </div>

    <div class="rpt-table-wrap">
        <table class="rpt-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Course</th>
                <th>Course No</th>
                <th>NVQ</th>
                <th>Laboratory</th>
                <th>Lab Code</th>
                <th>Instructors Assigned</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($assignmentRows as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= rpt_h($row['course_name']) ?></td>
                <td><?= rpt_h($row['course_no']) ?></td>
                <td><?= rpt_h($row['nvq_level']) ?></td>
                <td><?= rpt_h($row['lab_name'] ?: '—') ?></td>
                <td><?= rpt_h($row['lab_code'] ?: '—') ?></td>
                <td class="rpt-center"><?= rpt_num($row['instructor_count']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>5. Maintenance Overview</h2>
        <p>Recorded maintenance activity by status</p>
    </div>

    <div class="rpt-table-wrap">
        <table class="rpt-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Maintenance Status</th>
                <th>Records</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($maintenanceRows): ?>
                <?php foreach ($maintenanceRows as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= rpt_h($row['status'] ?: 'Not specified') ?></td>
                    <td class="rpt-center"><?= rpt_num($row['record_count']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" class="rpt-center">No maintenance records available.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="rpt-section">
    <div class="rpt-section-head">
        <h2>6. Administrative Observation</h2>
        <p>For review and necessary administrative action</p>
    </div>

    <div class="rpt-note">
        This report presents the current equipment register, laboratory allocation,
        equipment categories, course/laboratory/instructor assignment information
        and maintenance records available in the NVTI Baddegama Equipment Management System
        as at the report date. Items shown as damaged, missing or under maintenance
        should be reviewed and appropriate follow-up action taken where necessary.
    </div>

    <div class="rpt-signatures">
        <div class="rpt-sign">
            <strong>Prepared / System Officer</strong><br><br>
            Ravindra Lakshman<br>
            Senior Instructor – Software Development<br>
            NVTI Baddegama
        </div>

        <div class="rpt-sign">
            <strong>Reviewed / Recommended</strong><br><br>
            Deputy Director / Training Officer<br>
            NVTI Baddegama
        </div>
    </div>
</section>

<div class="rpt-footer">
    NVTI Baddegama • Equipment Asset Management System<br>
    Generated <?= rpt_h(date('d F Y, h:i A')) ?>
</div>

</div>

<?php if ($printMode): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        window.print();
    }, 400);
});
</script>
<?php endif; ?>

<?php require 'include/footer.php'; ?>
