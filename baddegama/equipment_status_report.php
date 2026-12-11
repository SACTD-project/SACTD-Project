<?php
$pageTitle = 'Equipment Status Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function esr_h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function esr_n($v) {
    return number_format((int)$v);
}

$summary = array(
    'records' => 0,
    'quantity' => 0,
    'active' => 0,
    'maintenance' => 0,
    'damaged' => 0,
    'missing' => 0,
    'disposed' => 0
);

$sql = "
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

$result = $con->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    if ($row) {
        foreach ($summary as $key => $value) {
            if (isset($row[$key])) {
                $summary[$key] = (int)$row[$key];
            }
        }
    }
}

$labRows = array();

$sql = "
    SELECT
        l.lab_name,
        l.lab_code,
        COALESCE(SUM(GREATEST(e.qty,1)),0) AS total_quantity,
        COALESCE(SUM(e.status='Active'),0) AS active_count,
        COALESCE(SUM(e.status='Under Maintenance'),0) AS maintenance_count,
        COALESCE(SUM(e.status='Damaged'),0) AS damaged_count,
        COALESCE(SUM(e.status='Missing'),0) AS missing_count,
        COALESCE(SUM(e.status='Disposed'),0) AS disposed_count
    FROM labs l
    LEFT JOIN equipment e ON e.lab_id = l.id
    WHERE l.status = 'Active'
    GROUP BY l.id, l.lab_name, l.lab_code
    ORDER BY l.lab_name ASC
";

$result = $con->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $labRows[] = $row;
    }
}

$attentionRows = array();

$sql = "
    SELECT
        e.itemno,
        e.gro_no,
        e.gio_no,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.location,
        e.status,
        l.lab_name,
        t.type_name
    FROM equipment e
    JOIN labs l ON l.id = e.lab_id
    JOIN equipment_types t ON t.id = e.equipment_type_id
    WHERE e.status IN ('Under Maintenance','Damaged','Missing')
    ORDER BY
        FIELD(e.status,'Damaged','Missing','Under Maintenance'),
        l.lab_name ASC,
        e.itemno ASC
";

$result = $con->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $attentionRows[] = $row;
    }
}

$maintenanceRows = array();

$sql = "
    SELECT
        em.status,
        COUNT(*) AS record_count
    FROM equipment_maintenance em
    GROUP BY em.status
    ORDER BY record_count DESC, em.status ASC
";

$result = $con->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $maintenanceRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Equipment Status Report</title>

<style>
@page{size:A4 landscape;margin:10mm 9mm 12mm}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{
    font-family:Arial,Helvetica,sans-serif;
    background:#f3f6f9;
    color:#1f2937;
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
.date-box{
    min-width:125px;
    border:1px solid #cbd5e1;
    background:#f8fafc;
    border-radius:6px;
    padding:7px 10px;
    text-align:center;
}
.date-box span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.date-box strong{
    display:block;
    color:#0f2748;
    font-size:9px;
    margin-top:3px;
}
.meta{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    border:1px solid #d7dee8;
    background:#f8fafc;
    margin-bottom:8px;
}
.meta-item{
    padding:6px 8px;
    border-right:1px solid #d7dee8;
}
.meta-item:last-child{border-right:0}
.meta-item span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.meta-item strong{
    display:block;
    color:#334155;
    font-size:7.5px;
    margin-top:2px;
}
.summary{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:5px;
    margin-bottom:8px;
}
.summary-card{
    border:1px solid #d7dee8;
    border-radius:5px;
    padding:6px;
    background:#fff;
}
.summary-card span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}
.summary-card strong{
    display:block;
    color:#0f2748;
    font-size:14px;
    margin-top:2px;
}
.summary-card.active strong{color:#047857}
.summary-card.warning strong{color:#d97706}
.summary-card.danger strong{color:#dc2626}
.summary-card.purple strong{color:#7c3aed}
.section{
    border:1px solid #d7dee8;
    margin-bottom:8px;
    background:#fff;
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
.section-head p{
    margin:2px 0 0;
    color:#64748b;
    font-size:6.5px;
}
table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}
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
    overflow-wrap:anywhere;
}
tbody tr:nth-child(even) td{background:#f8fafc}
.center{text-align:center}
.status-damaged{color:#dc2626;font-weight:800}
.status-missing{color:#7c3aed;font-weight:800}
.status-maintenance{color:#d97706;font-weight:800}
.two-column{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
}
.note{
    padding:7px 8px;
    color:#334155;
    font-size:7px;
    line-height:1.45;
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
.print-control{text-align:center;margin:15px}
.print-control button{
    background:#0f2748;
    color:#fff;
    border:0;
    padding:10px 18px;
    border-radius:6px;
    font-weight:800;
    cursor:pointer;
}
@media print{
    body{background:#fff}
    .report{max-width:none;margin:0;padding:0}
    .print-control{display:none}
    .meta,.summary{margin-bottom:6px}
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
                <div class="kicker">
                    National Vocational Training Institute – Baddegama
                </div>

                <div class="title">
                    Equipment Status Report
                </div>

                <p class="subtitle">
                    Official administrative report for Deputy Director / Training Officer
                </p>
            </div>

            <div class="date-box">
                <span>Report Date</span>
                <strong><?= esr_h(date('d F Y')) ?></strong>
            </div>

        </div>
    </div>

    <div class="meta">

        <div class="meta-item">
            <span>Document</span>
            <strong>Equipment Status Report</strong>
        </div>

        <div class="meta-item">
            <span>Purpose</span>
            <strong>Status Analysis &amp; Management Attention</strong>
        </div>

        <div class="meta-item">
            <span>Source</span>
            <strong>Live Equipment Management System Records</strong>
        </div>

    </div>

    <div class="summary">

        <div class="summary-card">
            <span>Equipment Records</span>
            <strong><?= esr_n($summary['records']) ?></strong>
        </div>

        <div class="summary-card">
            <span>Total Quantity</span>
            <strong><?= esr_n($summary['quantity']) ?></strong>
        </div>

        <div class="summary-card active">
            <span>Active</span>
            <strong><?= esr_n($summary['active']) ?></strong>
        </div>

        <div class="summary-card warning">
            <span>Under Maintenance</span>
            <strong><?= esr_n($summary['maintenance']) ?></strong>
        </div>

        <div class="summary-card danger">
            <span>Damaged</span>
            <strong><?= esr_n($summary['damaged']) ?></strong>
        </div>

        <div class="summary-card purple">
            <span>Missing</span>
            <strong><?= esr_n($summary['missing']) ?></strong>
        </div>

        <div class="summary-card">
            <span>Disposed</span>
            <strong><?= esr_n($summary['disposed']) ?></strong>
        </div>

    </div>

    <section class="section">

        <div class="section-head">
            <h2>1. Laboratory-wise Equipment Status</h2>
            <p>Current status distribution across active laboratories</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:4%">#</th>
                    <th style="width:25%">Laboratory</th>
                    <th style="width:9%">Lab Code</th>
                    <th style="width:10%">Quantity</th>
                    <th style="width:11%">Active</th>
                    <th style="width:13%">Maintenance</th>
                    <th style="width:10%">Damaged</th>
                    <th style="width:9%">Missing</th>
                    <th style="width:9%">Disposed</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($labRows): ?>

                <?php foreach ($labRows as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= esr_h($row['lab_name']) ?></strong></td>
                        <td><?= esr_h($row['lab_code']) ?></td>
                        <td class="center"><?= esr_n($row['total_quantity']) ?></td>
                        <td class="center"><?= esr_n($row['active_count']) ?></td>
                        <td class="center"><?= esr_n($row['maintenance_count']) ?></td>
                        <td class="center"><?= esr_n($row['damaged_count']) ?></td>
                        <td class="center"><?= esr_n($row['missing_count']) ?></td>
                        <td class="center"><?= esr_n($row['disposed_count']) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="center">
                        No laboratory records available.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </section>

    <section class="section">

        <div class="section-head">
            <h2>2. Items Requiring Management Attention</h2>
            <p>Damaged, missing and under-maintenance equipment records</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:12%">Item No</th>
                    <th style="width:20%">Laboratory</th>
                    <th style="width:12%">Equipment Type</th>
                    <th style="width:20%">Description / Model</th>
                    <th style="width:9%">IB No</th><th style="width:9%">GRO No</th><th style="width:9%">GIO No</th>
                    <th style="width:11%">Serial No</th>
                    <th style="width:7%">Location</th>
                    <th style="width:8%">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($attentionRows): ?>

                <?php foreach ($attentionRows as $row): ?>

                    <?php
                    $statusClass = 'status-maintenance';

                    if ($row['status'] === 'Damaged') {
                        $statusClass = 'status-damaged';
                    } elseif ($row['status'] === 'Missing') {
                        $statusClass = 'status-missing';
                    }
                    ?>

                    <tr>
                        <td><?= esr_h($row['itemno']) ?></td>
                        <td><?= esr_h($row['gro_no'] ?? '') ?></td>
                        <td><?= esr_h($row['gio_no'] ?? '') ?></td>
                        <td><?= esr_h($row['lab_name']) ?></td>
                        <td><?= esr_h($row['type_name']) ?></td>
                        <td><?= esr_h($row['description_model']) ?></td>
                        <td><?= esr_h($row['ib_no']) ?></td>
                        <td><?= esr_h($row['serial_no']) ?></td>
                        <td><?= esr_h($row['location']) ?></td>
                        <td class="<?= $statusClass ?>">
                            <?= esr_h($row['status']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="center">
                        No damaged, missing or under-maintenance equipment records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </section>

    <div class="two-column">

        <section class="section">

            <div class="section-head">
                <h2>3. Maintenance Overview</h2>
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
                            <td><?= esr_h($row['status'] ?: 'Not specified') ?></td>
                            <td class="center"><?= esr_n($row['record_count']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="center">
                            No maintenance records available.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </section>

        <section class="section">

            <div class="section-head">
                <h2>4. Administrative Observation</h2>
                <p>For review and necessary administrative action</p>
            </div>

            <div class="note">
                This report provides a current status view of equipment recorded in
                the NVTI Baddegama Equipment Management System. Damaged, missing and
                under-maintenance items should be verified and appropriate repair,
                replacement, recovery or other administrative action considered.
            </div>

        </section>

    </div>

    <section class="section closing">

        <div class="section-head">
            <h2>5. Certification &amp; Administrative Review</h2>
            <p>Official acknowledgement, review and approval</p>
        </div>

        <div class="signatures">

            <div class="signature">
                <strong>Prepared by / System Officer</strong>
                <br><br>
                Administration / Authorized Officer
                <br>
                NVTI Baddegama Equipment Management System
            </div>

            <div class="signature">
                <strong>Reviewed by / Training Officer</strong>
                <br><br>
                Name: ______________________________
                <br>
                Signature: __________________________
            </div>

            <div class="signature">
                <strong>Recommended / Approved by / Deputy Director</strong>
                <br><br>
                Name: ______________________________
                <br>
                Signature: __________________________
            </div>

        </div>

    </section>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>
            Equipment Status Report • Generated
            <?= esr_h(date('d F Y, h:i A')) ?>
        </span>
    </div>

</div>

<div class="print-control">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<script>
window.onload = function () {
    setTimeout(function () {
        window.print();
    }, 500);
};
</script>

</body>
</html>
