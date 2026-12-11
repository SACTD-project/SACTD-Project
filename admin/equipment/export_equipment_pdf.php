<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Full Equipment Report
| Print-ready PDF report
|--------------------------------------------------------------------------
*/

require 'include/auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die('Invalid equipment ID.');
}

/* Equipment */
$stmt = $con->prepare("
    SELECT
        e.*,
        l.lab_name,
        l.lab_code,
        t.type_name,
        t.type_code
    FROM equipment e
    JOIN labs l ON l.id = e.lab_id
    JOIN equipment_types t ON t.id = e.equipment_type_id
    WHERE e.id = ?
");

if (!$stmt) {
    die('Database Error: ' . htmlspecialchars($con->error));
}

$stmt->bind_param("i", $id);
$stmt->execute();

$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    die('Equipment not found.');
}

/* Maintenance */
$stmt = $con->prepare("
    SELECT
        maintenance_date,
        issue_observation,
        action_taken,
        parts_software,
        technician,
        status,
        remarks
    FROM equipment_maintenance
    WHERE equipment_id = ?
    ORDER BY maintenance_date DESC, id DESC
");

if (!$stmt) {
    die('Maintenance Database Error: ' . htmlspecialchars($con->error));
}

$stmt->bind_param("i", $id);
$stmt->execute();

$history = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Equipment Report - <?= htmlspecialchars($equipment['itemno']) ?></title>

<style>
@page {
    size: A4;
    margin: 14mm;
}

* {
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    color: #172033;
    margin: 0;
    background: #fff;
    font-size: 11px;
}

.report {
    max-width: 900px;
    margin: auto;
}

.header {
    text-align: center;
    border-bottom: 3px solid #123b73;
    padding-bottom: 12px;
    margin-bottom: 16px;
}

.header h1 {
    margin: 0;
    color: #123b73;
    font-size: 19px;
}

.header h2 {
    margin: 5px 0 0;
    font-size: 12px;
    color: #64748b;
    letter-spacing: .5px;
}

.asset-title {
    text-align: center;
    margin: 14px 0;
}

.asset-title h3 {
    margin: 0;
    color: #0f172a;
    font-size: 20px;
}

.asset-title p {
    margin: 4px 0;
    color: #64748b;
}

.section-title {
    background: #123b73;
    color: white;
    padding: 8px 10px;
    font-weight: bold;
    font-size: 12px;
    margin-top: 14px;
}

.details {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    border-left: 1px solid #dbe2ea;
    border-top: 1px solid #dbe2ea;
}

.detail {
    padding: 7px 8px;
    border-right: 1px solid #dbe2ea;
    border-bottom: 1px solid #dbe2ea;
    min-height: 43px;
}

.label {
    color: #64748b;
    font-size: 8px;
    text-transform: uppercase;
    font-weight: bold;
    margin-bottom: 3px;
}

.value {
    color: #172033;
    font-size: 10px;
    word-break: break-word;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 0;
}

th {
    background: #0f172a;
    color: white;
    text-align: left;
    padding: 7px 5px;
    font-size: 8px;
}

td {
    border: 1px solid #dbe2ea;
    padding: 6px 5px;
    vertical-align: top;
    font-size: 8px;
}

.status {
    font-weight: bold;
}

.footer {
    margin-top: 18px;
    padding-top: 8px;
    border-top: 1px solid #dbe2ea;
    color: #64748b;
    font-size: 8px;
    display: flex;
    justify-content: space-between;
}

.no-print {
    text-align: right;
    margin-bottom: 12px;
}

.no-print button {
    background: #123b73;
    color: white;
    border: 0;
    padding: 9px 16px;
    border-radius: 6px;
    cursor: pointer;
}

@media print {
    .no-print {
        display: none;
    }

    .section-title,
    th {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .report {
        max-width: none;
    }
}
</style>
</head>

<body>

<div class="no-print">
    <button onclick="window.print()">Export / Save as PDF</button>
</div>

<div class="report">

    <div class="header">
        <h1>NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA</h1>
        <h2>EQUIPMENT ASSET &amp; SERVICE REPORT</h2>
    </div>

    <div class="asset-title">
        <h3><?= htmlspecialchars($equipment['itemno']) ?></h3>
        <p>
            <?= htmlspecialchars($equipment['description_model']) ?>
            •
            <?= htmlspecialchars($equipment['lab_name']) ?>
        </p>
    </div>

    <div class="section-title">
        EQUIPMENT INFORMATION
    </div>

    <div class="details">

        <?php
        $details = [
            ['Asset ID', $equipment['itemno']],
            ['Lab', $equipment['lab_name']],
            ['Equipment Type', $equipment['type_name']],
            ['Description / Model', $equipment['description_model']],
            ['IB No', $equipment['ib_no']],
            ['Serial No', $equipment['serial_no']],
            ['HDD', $equipment['hdd']],
            ['RAM', $equipment['ram']],
            ['Processor', $equipment['processor']],
            ['Location', $equipment['location']],
            ['Purchase Date', $equipment['purchase_date']],
            ['Warranty Expiry', $equipment['warranty_expiry']],
            ['Status', $equipment['status']]
        ];
        ?>

        <?php foreach ($details as $d): ?>
            <div class="detail">
                <div class="label"><?= htmlspecialchars($d[0]) ?></div>
                <div class="value"><?= htmlspecialchars($d[1] ?? '') ?></div>
            </div>
        <?php endforeach; ?>

    </div>

    <div class="section-title">
        SERVICE / MAINTENANCE HISTORY
    </div>

    <?php if ($history->num_rows > 0): ?>

        <table>
            <thead>
                <tr>
                    <th style="width:8%">Date</th>
                    <th style="width:18%">Issue / Observation</th>
                    <th style="width:20%">Action Taken</th>
                    <th style="width:14%">Parts / Software</th>
                    <th style="width:12%">Technician</th>
                    <th style="width:10%">Status</th>
                    <th style="width:18%">Remarks</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($row = $history->fetch_assoc()): ?>

                <tr>
                    <td><?= htmlspecialchars($row['maintenance_date']) ?></td>

                    <td>
                        <?= nl2br(htmlspecialchars($row['issue_observation'] ?? '')) ?>
                    </td>

                    <td>
                        <?= nl2br(htmlspecialchars($row['action_taken'] ?? '')) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['parts_software'] ?? '') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['technician'] ?? '') ?>
                    </td>

                    <td class="status">
                        <?= htmlspecialchars($row['status'] ?? '') ?>
                    </td>

                    <td>
                        <?= nl2br(htmlspecialchars($row['remarks'] ?? '')) ?>
                    </td>
                </tr>

            <?php endwhile; ?>

            </tbody>
        </table>

    <?php else: ?>

        <div style="padding:14px; border:1px solid #dbe2ea; color:#64748b;">
            No service or maintenance records have been recorded for this equipment.
        </div>

    <?php endif; ?>

    <div class="footer">
        <span>NVTI – Baddegama | Equipment Management</span>
        <span>Generated: <?= date('Y-m-d H:i') ?></span>
    </div>

</div>

</body>
</html>
