<?php 
$pageTitle = 'Damaged / Missing Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function dmr_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function dmr_num($value) {
    return number_format((int)$value);
}

/*
|--------------------------------------------------------------------------
| Damaged / Missing Report
|--------------------------------------------------------------------------
| Uses the same equipment/labs/equipment_types structure as the working
| Equipment Asset Register report.
|--------------------------------------------------------------------------
*/

$damagedCount = 0;
$missingCount = 0;
$disposedCount = 0;

$summarySql = "
    SELECT
        COALESCE(SUM(status = 'Damaged'), 0) AS damaged_count,
        COALESCE(SUM(status = 'Missing'), 0) AS missing_count,
        COALESCE(SUM(status = 'Disposed'), 0) AS disposed_count
    FROM equipment
";

if ($result = $con->query($summarySql)) {
    $row = $result->fetch_assoc();

    if ($row) {
        $damagedCount = (int)($row['damaged_count'] ?? 0);
        $missingCount = (int)($row['missing_count'] ?? 0);
        $disposedCount = (int)($row['disposed_count'] ?? 0);
    }

    $result->free();
}

/*
 * Main register
 */
$rows = [];

$sql = "
    SELECT
        e.itemno,
        l.lab_name,
        t.type_name,
        e.qty,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.location,
        e.status
    FROM equipment e
    JOIN labs l ON l.id = e.lab_id
    JOIN equipment_types t ON t.id = e.equipment_type_id
    WHERE e.status IN ('Damaged', 'Missing', 'Disposed')
    ORDER BY
        FIELD(e.status, 'Damaged', 'Missing', 'Disposed'),
        l.lab_name ASC,
        e.itemno ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NVTI Baddegama - Damaged / Missing Report</title>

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
    background: #f3f6f9;
    color: #1f2937;
    font-size: 9px;
}

.report {
    max-width: 1450px;
    margin: 18px auto;
    background: #ffffff;
    padding: 20px 22px 16px;
}

.header {
    border-bottom: 2px solid #0f2748;
    padding-bottom: 8px;
    margin-bottom: 9px;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
}

.kicker {
    color: #0f2748;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.title {
    color: #0f2748;
    font-size: 20px;
    font-weight: 900;
    margin: 4px 0 2px;
}

.subtitle {
    color: #64748b;
    font-size: 8px;
    margin: 0;
}

.date-box {
    min-width: 125px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    padding: 7px 10px;
    text-align: center;
}

.date-box span {
    display: block;
    color: #64748b;
    font-size: 6px;
    font-weight: 800;
    text-transform: uppercase;
}

.date-box strong {
    display: block;
    color: #0f2748;
    font-size: 9px;
    margin-top: 3px;
}

.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    margin-bottom: 9px;
}

.summary-card {
    border: 1px solid #d7dee8;
    background: #ffffff;
    padding: 7px 9px;
    border-radius: 5px;
}

.summary-card span {
    display: block;
    color: #64748b;
    font-size: 6px;
    font-weight: 800;
    text-transform: uppercase;
}

.summary-card strong {
    display: block;
    color: #0f2748;
    font-size: 16px;
    margin-top: 2px;
}

.summary-card.damaged strong {
    color: #dc2626;
}

.summary-card.missing strong {
    color: #7c3aed;
}

.summary-card.disposed strong {
    color: #475569;
}

.section {
    border: 1px solid #d7dee8;
    margin-bottom: 8px;
    background: #ffffff;
}

.section-head {
    background: #f8fafc;
    border-bottom: 1px solid #d7dee8;
    padding: 6px 8px;
}

.section-head h2 {
    margin: 0;
    color: #0f2748;
    font-size: 11px;
    font-weight: 900;
}

.section-head p {
    margin: 2px 0 0;
    color: #64748b;
    font-size: 6.5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

th {
    background: #0f2748;
    color: #ffffff;
    border: 1px solid #0f2748;
    padding: 5px 4px;
    font-size: 6.8px;
    text-align: left;
}

td {
    border: 1px solid #cbd5e1;
    padding: 4px;
    font-size: 6.8px;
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

.status-damaged {
    color: #dc2626;
    font-weight: 900;
}

.status-missing {
    color: #7c3aed;
    font-weight: 900;
}

.status-disposed {
    color: #475569;
    font-weight: 900;
}

.note {
    padding: 8px;
    font-size: 7px;
    line-height: 1.55;
    color: #334155;
}

.signatures {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18mm;
    padding: 10mm 8px 7mm;
}

.signature {
    border-top: 1px solid #334155;
    padding-top: 5px;
    min-height: 18mm;
    font-size: 7px;
    color: #334155;
    line-height: 1.45;
}

.footer {
    border-top: 1px solid #cbd5e1;
    padding-top: 5px;
    display: flex;
    justify-content: space-between;
    color: #64748b;
    font-size: 6px;
}

.print-control {
    text-align: center;
    margin: 15px;
}

.print-control button {
    background: #0f2748;
    color: #ffffff;
    border: 0;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: 800;
    cursor: pointer;
}

@media print {
    body {
        background: #ffffff;
    }

    .report {
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .print-control {
        display: none;
    }

    thead {
        display: table-header-group;
    }

    tr {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .section {
        break-inside: auto;
    }

    .closing {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}
</style>
</head>

<body>

<div class="report">

    <div class="header">
        <div class="header-top">

            <div>
                <div class="kicker">
                    National Vocational Training Institute – Baddegama
                </div>

                <div class="title">
                    Damaged / Missing Report
                </div>

                <p class="subtitle">
                    Official equipment report for damaged, missing and disposed items
                </p>
            </div>

            <div class="date-box">
                <span>Report Date</span>
                <strong><?= dmr_h(date('d F Y')) ?></strong>
            </div>

        </div>
    </div>

    <div class="summary">

        <div class="summary-card damaged">
            <span>Total Damaged</span>
            <strong><?= dmr_num($damagedCount) ?></strong>
        </div>

        <div class="summary-card missing">
            <span>Total Missing</span>
            <strong><?= dmr_num($missingCount) ?></strong>
        </div>

        <div class="summary-card disposed">
            <span>Total Disposed</span>
            <strong><?= dmr_num($disposedCount) ?></strong>
        </div>

    </div>

    <section class="section">

        <div class="section-head">
            <h2>1. Damaged / Missing / Disposed Equipment Register</h2>

            <p>
                Current equipment records requiring investigation, repair,
                recovery or administrative follow-up.
            </p>
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width:10%">Item No</th>
                    <th style="width:13%">Laboratory</th>
                    <th style="width:10%">Equipment Type</th>
                    <th style="width:19%">Description / Model</th>
                    <th style="width:8%">IB No</th>
                    <th style="width:11%">Serial No</th>
                    <th style="width:8%">Location</th>
                    <th style="width:6%">Qty</th>
                    <th style="width:8%">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($rows): ?>

                <?php foreach ($rows as $row): ?>

                    <?php
                    $statusClass = '';

                    if ($row['status'] === 'Damaged') {
                        $statusClass = 'status-damaged';
                    } elseif ($row['status'] === 'Missing') {
                        $statusClass = 'status-missing';
                    } elseif ($row['status'] === 'Disposed') {
                        $statusClass = 'status-disposed';
                    }
                    ?>

                    <tr>

                        <td><?= dmr_h($row['itemno']) ?></td>

                        <td><?= dmr_h($row['lab_name']) ?></td>

                        <td><?= dmr_h($row['type_name']) ?></td>

                        <td><?= dmr_h($row['description_model']) ?></td>

                        <td><?= dmr_h($row['ib_no']) ?></td>

                        <td><?= dmr_h($row['serial_no']) ?></td>

                        <td><?= dmr_h($row['location']) ?></td>

                        <td class="center">
                            <?= dmr_num($row['qty'] ?? 1) ?>
                        </td>

                        <td class="<?= $statusClass ?>">
                            <?= dmr_h($row['status']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="center" style="padding:14px;">
                        No damaged, missing or disposed equipment records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </section>

    <section class="section">

        <div class="section-head">
            <h2>2. Administrative Observation &amp; Follow-up</h2>

            <p>
                For technical verification and necessary administrative action.
            </p>
        </div>

        <div class="note">

            <strong>Damaged Equipment:</strong>
            Items reported as damaged should be technically inspected and
            repaired or replaced according to the applicable administrative
            procedure.

            <br><br>

            <strong>Missing Equipment:</strong>
            Missing items should be investigated and the appropriate recovery,
            reporting and administrative action should be recorded.

            <br><br>

            <strong>Disposed Equipment:</strong>
            Disposed items should have the relevant approved disposal
            documentation maintained with the equipment record.

        </div>

    </section>

    <section class="section closing">

        <div class="section-head">
            <h2>3. Certification &amp; Administrative Review</h2>

            <p>
                Official acknowledgement, review and approval.
            </p>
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

        <span>
            NVTI Baddegama • Equipment Management System
        </span>

        <span>
            Damaged / Missing Report •
            <?= dmr_h(date('d F Y, h:i A')) ?>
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
