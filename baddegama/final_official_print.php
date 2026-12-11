<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Final Official Print
|--------------------------------------------------------------------------
| 5-page consolidated administrative equipment report
|--------------------------------------------------------------------------
*/

$pageTitle = 'Final Official Print';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function fop_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function fop_n($value) {
    return number_format((int)$value);
}

/* ------------------------------------------------------------------
   1. Overall summary
   ------------------------------------------------------------------ */

$summary = array(
    'records' => 0,
    'quantity' => 0,
    'active' => 0,
    'maintenance' => 0,
    'damaged' => 0,
    'missing' => 0,
    'disposed' => 0,
    'labs' => 0,
    'types' => 0,
    'maintenance_records' => 0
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

if ($result = $con->query($sql)) {
    $row = $result->fetch_assoc();

    if ($row) {
        $summary['records'] = (int)($row['records'] ?? 0);
        $summary['quantity'] = (int)($row['quantity'] ?? 0);
        $summary['active'] = (int)($row['active'] ?? 0);
        $summary['maintenance'] = (int)($row['maintenance'] ?? 0);
        $summary['damaged'] = (int)($row['damaged'] ?? 0);
        $summary['missing'] = (int)($row['missing'] ?? 0);
        $summary['disposed'] = (int)($row['disposed'] ?? 0);
    }
}

function fop_count($con, $sql, $field) {
    $result = $con->query($sql);

    if (!$result) {
        return 0;
    }

    $row = $result->fetch_assoc();

    return (int)($row[$field] ?? 0);
}

$summary['labs'] = fop_count(
    $con,
    "SELECT COUNT(*) AS c FROM labs WHERE status='Active'",
    'c'
);

$summary['types'] = fop_count(
    $con,
    "SELECT COUNT(*) AS c FROM equipment_types WHERE status='Active'",
    'c'
);

$summary['maintenance_records'] = fop_count(
    $con,
    "SELECT COUNT(*) AS c FROM equipment_maintenance",
    'c'
);

/* ------------------------------------------------------------------
   2. Laboratory summary
   ------------------------------------------------------------------ */

$labRows = array();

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
   3. Equipment type summary
   ------------------------------------------------------------------ */

$typeRows = array();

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
   4. Course / laboratory / instructor assignment
   ------------------------------------------------------------------ */

$assignmentRows = array();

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
        c.course_no,
        c.course_name,
        c.nvq_level,
        l.id,
        l.lab_name,
        l.lab_code
    ORDER BY c.course_name ASC, l.lab_name ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $assignmentRows[] = $row;
    }
}

/* ------------------------------------------------------------------
   5. Complete asset register
   ------------------------------------------------------------------ */

$assetRows = array();

$sql = "
    SELECT
        e.itemno,
        l.lab_name,
        t.type_name,
        e.qty,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.hdd,
        e.ram,
        e.processor,
        e.location,
        e.status
    FROM equipment e
    JOIN labs l ON l.id=e.lab_id
    JOIN equipment_types t ON t.id=e.equipment_type_id
    ORDER BY l.lab_name ASC, e.itemno ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $assetRows[] = $row;
    }
}

/* ------------------------------------------------------------------
   6. Maintenance overview
   ------------------------------------------------------------------ */

$maintenanceRows = array();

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

/* ------------------------------------------------------------------
   7. Damaged / missing / disposed items
   ------------------------------------------------------------------ */

$issueRows = array();

$sql = "
    SELECT
        e.itemno,
        l.lab_name,
        t.type_name,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.location,
        e.status
    FROM equipment e
    JOIN labs l ON l.id=e.lab_id
    JOIN equipment_types t ON t.id=e.equipment_type_id
    WHERE e.status IN ('Damaged','Missing','Disposed')
    ORDER BY
        FIELD(e.status,'Damaged','Missing','Disposed'),
        l.lab_name ASC,
        e.itemno ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $issueRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Final Official Print</title>

<style>
@page {
    size: A4 landscape;
    margin: 9mm;
}

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #e9eef4;
    color: #1f2937;
    font-size: 8px;
}

.print-control {
    text-align: center;
    padding: 12px;
}

.print-control button {
    background: #0f2748;
    color: #fff;
    border: 0;
    border-radius: 6px;
    padding: 10px 18px;
    font-weight: 800;
    cursor: pointer;
}

.page {
    width: 100%;
    min-height: 190mm;
    background: #fff;
    margin: 12px auto;
    padding: 8mm 7mm;
    position: relative;
    break-after: page;
    page-break-after: always;
}

.page:last-of-type {
    break-after: auto;
    page-break-after: auto;
}

.page-header {
    border-bottom: 2px solid #0f2748;
    padding-bottom: 5px;
    margin-bottom: 7px;
}

.kicker {
    color: #0f2748;
    font-size: 7px;
    font-weight: 900;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.title {
    color: #0f2748;
    font-size: 18px;
    font-weight: 900;
    margin-top: 3px;
}

.subtitle {
    color: #64748b;
    font-size: 7px;
    margin-top: 2px;
}

.date-box {
    position: absolute;
    right: 7mm;
    top: 8mm;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    padding: 5px 10px;
    min-width: 115px;
    text-align: center;
}

.date-box small {
    display: block;
    color: #64748b;
    font-size: 5px;
    text-transform: uppercase;
    font-weight: 800;
}

.date-box strong {
    display: block;
    color: #0f2748;
    font-size: 8px;
    margin-top: 2px;
}

.page-no {
    position: absolute;
    right: 7mm;
    bottom: 4mm;
    color: #64748b;
    font-size: 6px;
}

.cover {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.cover .kicker {
    font-size: 10px;
    letter-spacing: 1.6px;
}

.cover h1 {
    color: #0f2748;
    font-size: 28px;
    margin: 9px 0 5px;
}

.cover h2 {
    color: #475569;
    font-size: 13px;
    font-weight: 700;
    margin: 0;
}

.cover-line {
    width: 55%;
    height: 2px;
    background: #0f2748;
    margin: 18px auto;
}

.cover-box {
    border: 1px solid #d7dee8;
    background: #f8fafc;
    width: 65%;
    margin: 0 auto;
    padding: 12px;
    text-align: left;
}

.cover-box div {
    margin: 4px 0;
}

.cover-box strong {
    color: #0f2748;
}

.section {
    border: 1px solid #d7dee8;
    margin-bottom: 6px;
    background: #fff;
}

.section-head {
    background: #f8fafc;
    border-bottom: 1px solid #d7dee8;
    padding: 5px 7px;
}

.section-head h2 {
    margin: 0;
    color: #0f2748;
    font-size: 10px;
    font-weight: 900;
}

.section-head p {
    margin: 2px 0 0;
    color: #64748b;
    font-size: 6px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 4px;
    padding: 6px;
}

.card {
    border: 1px solid #d7dee8;
    padding: 5px;
    background: #fff;
}

.card span {
    display: block;
    color: #64748b;
    font-size: 5.5px;
    font-weight: 800;
    text-transform: uppercase;
}

.card strong {
    display: block;
    color: #0f2748;
    font-size: 13px;
    margin-top: 2px;
}

.active strong { color: #047857; }
.warning strong { color: #d97706; }
.danger strong { color: #dc2626; }
.purple strong { color: #7c3aed; }

.note {
    padding: 6px 8px;
    color: #475569;
    font-size: 6.5px;
    line-height: 1.4;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

th {
    background: #0f2748;
    color: #fff;
    border: 1px solid #0f2748;
    padding: 4px 3px;
    font-size: 6px;
    text-align: left;
}

td {
    border: 1px solid #cbd5e1;
    padding: 3px;
    font-size: 6px;
    color: #334155;
    vertical-align: top;
    overflow-wrap: anywhere;
}

tbody tr:nth-child(even) td {
    background: #f8fafc;
}

.center {
    text-align: center;
}

.two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
}

.signatures {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18mm;
    padding: 12mm 7px 5mm;
}

.signature {
    border-top: 1px solid #334155;
    padding-top: 5px;
    min-height: 18mm;
    font-size: 6.5px;
    line-height: 1.4;
}

.footer {
    position: absolute;
    left: 7mm;
    right: 7mm;
    bottom: 4mm;
    border-top: 1px solid #cbd5e1;
    padding-top: 3px;
    display: flex;
    justify-content: space-between;
    color: #64748b;
    font-size: 5.5px;
}

@media print {
    body {
        background: #fff;
    }

    .print-control {
        display: none;
    }

    .page {
        margin: 0;
        min-height: auto;
        height: 192mm;
        box-shadow: none;
    }
}
</style>
</head>

<body>

<div class="print-control">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<!-- PAGE 1 -->
<section class="page cover">

    <div class="kicker">
        National Vocational Training Institute – Baddegama
    </div>

    <h1>Equipment Management</h1>

    <h2>Final Official Print</h2>

    <div class="cover-line"></div>

    <div class="cover-box">

        <div>
            <strong>Document:</strong>
            Final Official Equipment Management Report
        </div>

        <div>
            <strong>Purpose:</strong>
            Official administrative review and record
        </div>

        <div>
            <strong>Prepared for:</strong>
            Deputy Director / Training Officer
        </div>

        <div>
            <strong>Report Date:</strong>
            <?= fop_h(date('d F Y')) ?>
        </div>

        <div>
            <strong>Source:</strong>
            NVTI Baddegama Equipment Management System
        </div>

    </div>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Final Official Print • Page 1 of 6</span>
    </div>

</section>

<!-- PAGE 2 -->
<section class="page">

    <div class="date-box">
        <small>Report Date</small>
        <strong><?= fop_h(date('d F Y')) ?></strong>
    </div>

    <div class="page-header">
        <div class="kicker">
            National Vocational Training Institute – Baddegama
        </div>

        <div class="title">
            Final Official Print
        </div>

        <div class="subtitle">
            Executive equipment and system position
        </div>
    </div>

    <section class="section">

        <div class="section-head">
            <h2>1. Executive Summary</h2>
            <p>Current overall equipment and system position</p>
        </div>

        <div class="cards">

            <div class="card">
                <span>Equipment Records</span>
                <strong><?= fop_n($summary['records']) ?></strong>
            </div>

            <div class="card">
                <span>Total Quantity</span>
                <strong><?= fop_n($summary['quantity']) ?></strong>
            </div>

            <div class="card active">
                <span>Active</span>
                <strong><?= fop_n($summary['active']) ?></strong>
            </div>

            <div class="card warning">
                <span>Maintenance</span>
                <strong><?= fop_n($summary['maintenance']) ?></strong>
            </div>

            <div class="card danger">
                <span>Damaged</span>
                <strong><?= fop_n($summary['damaged']) ?></strong>
            </div>

            <div class="card purple">
                <span>Missing</span>
                <strong><?= fop_n($summary['missing']) ?></strong>
            </div>

            <div class="card">
                <span>Disposed</span>
                <strong><?= fop_n($summary['disposed']) ?></strong>
            </div>

            <div class="card">
                <span>Active Labs</span>
                <strong><?= fop_n($summary['labs']) ?></strong>
            </div>

        </div>

        <div class="note">
            <strong>System coverage:</strong>
            <?= fop_n($summary['records']) ?> equipment records representing
            <?= fop_n($summary['quantity']) ?> total units across
            <?= fop_n($summary['labs']) ?> active laboratories.
            The register contains <?= fop_n($summary['types']) ?> active equipment
            types and <?= fop_n($summary['maintenance_records']) ?> maintenance entries.
        </div>

    </section>

    <section class="section">

        <div class="section-head">
            <h2>2. Equipment Type Summary</h2>
            <p>Distribution of equipment by category</p>
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width:6%">#</th>
                    <th>Equipment Type</th>
                    <th style="width:15%">Code</th>
                    <th style="width:18%">Records</th>
                    <th style="width:20%">Total Quantity</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($typeRows as $i => $row): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= fop_h($row['type_name']) ?></strong></td>
                    <td><?= fop_h($row['type_code']) ?></td>
                    <td class="center"><?= fop_n($row['equipment_records']) ?></td>
                    <td class="center"><?= fop_n($row['total_quantity']) ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Final Official Print • Page 2 of 6</span>
    </div>

</section>

<!-- PAGE 3 -->
<section class="page">

    <div class="page-header">
        <div class="kicker">
            National Vocational Training Institute – Baddegama
        </div>

        <div class="title">
            Laboratory / Course / Instructor Position
        </div>

        <div class="subtitle">
            Current allocation and operational structure
        </div>
    </div>

    <section class="section">

        <div class="section-head">
            <h2>3. Laboratory-wise Equipment Summary</h2>
            <p>Equipment records and current status by laboratory</p>
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width:4%">#</th>
                    <th>Laboratory</th>
                    <th style="width:10%">Code</th>
                    <th style="width:10%">Records</th>
                    <th style="width:11%">Quantity</th>
                    <th style="width:10%">Active</th>
                    <th style="width:13%">Maintenance</th>
                    <th style="width:10%">Damaged</th>
                    <th style="width:10%">Missing</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($labRows as $i => $row): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= fop_h($row['lab_name']) ?></strong></td>
                    <td><?= fop_h($row['lab_code']) ?></td>
                    <td class="center"><?= fop_n($row['equipment_records']) ?></td>
                    <td class="center"><?= fop_n($row['total_quantity']) ?></td>
                    <td class="center"><?= fop_n($row['active_count']) ?></td>
                    <td class="center"><?= fop_n($row['maintenance_count']) ?></td>
                    <td class="center"><?= fop_n($row['damaged_count']) ?></td>
                    <td class="center"><?= fop_n($row['missing_count']) ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>

    <section class="section">

        <div class="section-head">
            <h2>4. Course / Laboratory / Instructor Assignment</h2>
            <p>Current assignment structure maintained in the system</p>
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width:4%">#</th>
                    <th>Course</th>
                    <th style="width:13%">Course No</th>
                    <th style="width:8%">NVQ</th>
                    <th>Laboratory</th>
                    <th style="width:12%">Lab Code</th>
                    <th style="width:13%">Instructors</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($assignmentRows as $i => $row): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= fop_h($row['course_name']) ?></td>
                    <td><?= fop_h($row['course_no']) ?></td>
                    <td><?= fop_h($row['nvq_level']) ?></td>
                    <td><?= fop_h($row['lab_name'] ?: '—') ?></td>
                    <td><?= fop_h($row['lab_code'] ?: '—') ?></td>
                    <td class="center"><?= fop_n($row['instructor_count']) ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Final Official Print • Page 3 of 6</span>
    </div>

</section>

<!-- PAGE 4 -->
<section class="page">

    <div class="page-header">
        <div class="kicker">National Vocational Training Institute – Baddegama</div>
        <div class="title">Complete Equipment Asset Register — Part 1</div>
        <div class="subtitle">Detailed asset identification and technical information</div>
    </div>

    <section class="section">
        <div class="section-head">
            <h2>5. Equipment Asset Register — Part 1</h2>
            <p>Official asset records currently maintained in the system</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:9%">Item No</th>
                    <th style="width:11%">Laboratory</th>
                    <th style="width:8%">Type</th>
                    <th style="width:4%">Qty</th>
                    <th style="width:13%">Description / Model</th>
                    <th style="width:7%">IB No</th>
                    <th style="width:11%">Serial No</th>
                    <th style="width:9%">Storage</th>
                    <th style="width:6%">RAM</th>
                    <th style="width:9%">Processor</th>
                    <th style="width:7%">Location</th>
                    <th style="width:6%">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (array_slice($assetRows, 0, 44) as $row): ?>
                <tr>
                    <td><?= fop_h($row['itemno']) ?></td>
                    <td><?= fop_h($row['lab_name']) ?></td>
                    <td><?= fop_h($row['type_name']) ?></td>
                    <td class="center"><?= fop_n($row['qty'] ?? 1) ?></td>
                    <td><?= fop_h($row['description_model']) ?></td>
                    <td><?= fop_h($row['ib_no']) ?></td>
                    <td><?= fop_h($row['serial_no']) ?></td>
                    <td><?= fop_h($row['hdd']) ?></td>
                    <td><?= fop_h($row['ram']) ?></td>
                    <td><?= fop_h($row['processor']) ?></td>
                    <td><?= fop_h($row['location']) ?></td>
                    <td><?= fop_h($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <div class="note">
        Part 1 of the complete asset register. The continuation is provided on the following page.
    </div>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Final Official Print • Page 4 of 6</span>
    </div>
</section>

<!-- PAGE 6 -->
<section class="page">

    <div class="page-header">
        <div class="kicker">National Vocational Training Institute – Baddegama</div>
        <div class="title">Complete Equipment Asset Register — Part 2</div>
        <div class="subtitle">Continuation of detailed asset identification and technical information</div>
    </div>

    <section class="section">
        <div class="section-head">
            <h2>5. Equipment Asset Register — Part 2</h2>
            <p>Continuation of official asset records</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:9%">Item No</th>
                    <th style="width:11%">Laboratory</th>
                    <th style="width:8%">Type</th>
                    <th style="width:4%">Qty</th>
                    <th style="width:13%">Description / Model</th>
                    <th style="width:7%">IB No</th>
                    <th style="width:11%">Serial No</th>
                    <th style="width:9%">Storage</th>
                    <th style="width:6%">RAM</th>
                    <th style="width:9%">Processor</th>
                    <th style="width:7%">Location</th>
                    <th style="width:6%">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (array_slice($assetRows, 44) as $row): ?>
                <tr>
                    <td><?= fop_h($row['itemno']) ?></td>
                    <td><?= fop_h($row['lab_name']) ?></td>
                    <td><?= fop_h($row['type_name']) ?></td>
                    <td class="center"><?= fop_n($row['qty'] ?? 1) ?></td>
                    <td><?= fop_h($row['description_model']) ?></td>
                    <td><?= fop_h($row['ib_no']) ?></td>
                    <td><?= fop_h($row['serial_no']) ?></td>
                    <td><?= fop_h($row['hdd']) ?></td>
                    <td><?= fop_h($row['ram']) ?></td>
                    <td><?= fop_h($row['processor']) ?></td>
                    <td><?= fop_h($row['location']) ?></td>
                    <td><?= fop_h($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <div class="note">
        Part 2 completes the equipment asset register. The register reflects the records available at the time of report generation.
    </div>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Final Official Print • Page 5 of 6</span>
    </div>
</section>

<!-- PAGE 5 -->
<section class="page">

    <div class="page-header">
        <div class="kicker">
            National Vocational Training Institute – Baddegama
        </div>

        <div class="title">
            Maintenance, Issues &amp; Administrative Review
        </div>

        <div class="subtitle">
            Final administrative observation and certification
        </div>
    </div>

    <div class="two">

        <section class="section">

            <div class="section-head">
                <h2>6. Maintenance Overview</h2>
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
                            <td><?= fop_h($row['status'] ?: 'Not specified') ?></td>
                            <td class="center"><?= fop_n($row['record_count']) ?></td>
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
                <h2>7. Damaged / Missing / Disposed Summary</h2>
                <p>Items requiring investigation or administrative follow-up</p>
            </div>

            <table>

                <thead>
                    <tr>
                        <th>Status</th>
                        <th style="width:30%">Count</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Damaged</td>
                        <td class="center"><?= fop_n($summary['damaged']) ?></td>
                    </tr>

                    <tr>
                        <td>Missing</td>
                        <td class="center"><?= fop_n($summary['missing']) ?></td>
                    </tr>

                    <tr>
                        <td>Disposed</td>
                        <td class="center"><?= fop_n($summary['disposed']) ?></td>
                    </tr>
                </tbody>

            </table>

        </section>

    </div>

    <section class="section">

        <div class="section-head">
            <h2>8. Issue Register</h2>
            <p>Damaged, missing and disposed equipment requiring administrative attention</p>
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width:11%">Item No</th>
                    <th style="width:16%">Laboratory</th>
                    <th style="width:11%">Type</th>
                    <th style="width:22%">Description / Model</th>
                    <th style="width:10%">IB No</th>
                    <th style="width:12%">Serial No</th>
                    <th style="width:9%">Location</th>
                    <th style="width:9%">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($issueRows): ?>

                <?php foreach ($issueRows as $row): ?>

                    <tr>
                        <td><?= fop_h($row['itemno']) ?></td>
                        <td><?= fop_h($row['lab_name']) ?></td>
                        <td><?= fop_h($row['type_name']) ?></td>
                        <td><?= fop_h($row['description_model']) ?></td>
                        <td><?= fop_h($row['ib_no']) ?></td>
                        <td><?= fop_h($row['serial_no']) ?></td>
                        <td><?= fop_h($row['location']) ?></td>
                        <td><strong><?= fop_h($row['status']) ?></strong></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="center">
                        No damaged, missing or disposed equipment records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </section>

    <section class="section">

        <div class="section-head">
            <h2>9. Administrative Observation</h2>
            <p>Final management review</p>
        </div>

        <div class="note">

            This Final Official Print presents the equipment position available
            in the NVTI Baddegama Equipment Management System as at the report date.

            Damaged equipment should be technically inspected and repaired or
            replaced according to the applicable procedure. Missing equipment
            should be investigated and the required administrative recovery or
            reporting action completed. Under-maintenance equipment should be
            followed up until its current status is updated in the system.

            Relevant repair reports, quotations, approvals and disposal
            documentation should be retained with the applicable administrative
            records where required.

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
        <span>Final Official Print • Page 6 of 6</span>
    </div>

</section>

<script>
window.onload = function () {
    setTimeout(function () {
        window.print();
    }, 500);
};
</script>

</body>
</html>
