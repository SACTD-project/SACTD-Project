<?php
require 'include/auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id < 1) {
    die('Equipment ID is missing.');
}

$s = $con->prepare(
    'SELECT e.*, l.lab_name, l.lab_code, t.type_name, t.type_code
     FROM equipment e
     JOIN labs l ON l.id = e.lab_id
     JOIN equipment_types t ON t.id = e.equipment_type_id
     WHERE e.id = ?'
);

$s->bind_param('i', $id);
$s->execute();
$equipment = $s->get_result()->fetch_assoc();

if (!$equipment) {
    die('Equipment not found.');
}

$m = $con->prepare(
    'SELECT *
     FROM equipment_maintenance
     WHERE equipment_id = ?
     ORDER BY maintenance_date DESC, id DESC'
);

$m->bind_param('i', $id);
$m->execute();
$history = $m->get_result();

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$qty = max(1, (int)($equipment['qty'] ?? 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= h($equipment['itemno']) ?> - Full Equipment Report</title>

<style>
@page {
    size: A4;
    margin: 12mm;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    color: #172b4d;
    font-size: 10px;
    background: #fff;
}

.header {
    border-bottom: 3px solid #0f2748;
    padding-bottom: 10px;
    margin-bottom: 14px;
}

.header-top {
    display: table;
    width: 100%;
}

.header-left,
.header-right {
    display: table-cell;
    vertical-align: middle;
}

.header-right {
    text-align: right;
    width: 28%;
}

.org {
    font-size: 16px;
    font-weight: 800;
    color: #0f2748;
}

.sub {
    margin-top: 3px;
    color: #64748b;
    font-size: 10px;
}

.report-title {
    font-size: 19px;
    font-weight: 800;
    margin-top: 12px;
    color: #0f2748;
}

.asset-id {
    font-size: 20px;
    font-weight: 800;
    color: #0f2748;
}

.badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 14px;
    background: #e8f7f1;
    color: #087f5b;
    font-weight: 700;
}

.section {
    margin-top: 14px;
    border: 1px solid #d8e0ea;
    border-radius: 8px;
    overflow: hidden;
}

.section-title {
    background: #0f172a;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 8px 10px;
}

.details {
    padding: 10px;
    display: table;
    width: 100%;
}

.detail-cell {
    width: 33.333%;
    display: inline-block;
    vertical-align: top;
    padding: 5px;
}

.detail-box {
    border: 1px solid #dbe2ea;
    border-radius: 6px;
    padding: 8px;
    min-height: 50px;
}

.label {
    font-size: 7.5px;
    text-transform: uppercase;
    color: #7890a8;
    font-weight: 700;
    margin-bottom: 4px;
}

.value {
    font-size: 10px;
    font-weight: 600;
    color: #172b4d;
    word-break: break-word;
}

.notes {
    margin: 0 10px 10px;
    padding: 9px;
    background: #f8fafc;
    border-radius: 6px;
    border-left: 3px solid #0f766e;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #0f172a;
    color: #fff;
    padding: 7px 5px;
    font-size: 8px;
    text-align: left;
}

td {
    border: 1px solid #dbe2ea;
    padding: 6px 5px;
    vertical-align: top;
    font-size: 8.5px;
    word-break: break-word;
}

tr:nth-child(even) td {
    background: #f8fafc;
}

.footer {
    margin-top: 16px;
    padding-top: 8px;
    border-top: 1px solid #cbd5e1;
    display: table;
    width: 100%;
    color: #64748b;
    font-size: 7.5px;
}

.footer-left,
.footer-right {
    display: table-cell;
}

.footer-right {
    text-align: right;
}

.no-print {
    text-align: center;
    margin: 18px 0;
}

.no-print button,
.no-print a {
    border: 0;
    padding: 9px 16px;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-weight: 700;
    margin: 3px;
}

.print-btn {
    background: #0f766e;
    color: #fff;
}

.back-btn {
    background: #e2e8f0;
    color: #172b4d;
}

@media print {
    .no-print {
        display: none !important;
    }

    .section {
        break-inside: auto;
    }

    tr {
        break-inside: avoid;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="header-top">
        <div class="header-left">
            <div class="org">NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA</div>
            <div class="sub">Equipment Asset Management System</div>
            <div class="report-title">FULL EQUIPMENT REPORT</div>
        </div>

        <div class="header-right">
            <div class="asset-id"><?= h($equipment['itemno']) ?></div>
            <div style="margin-top:6px">
                <span class="badge"><?= h($equipment['status']) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Equipment Identification & Details</div>

    <div class="details">

        <?php
        $details = [
            ['Asset ID', $equipment['itemno']],
            ['Quantity', str_pad((string)$qty, 2, '0', STR_PAD_LEFT)],
            ['Lab', $equipment['lab_name']],
            ['Equipment Type', $equipment['type_name']],
            ['Description / Model', $equipment['description_model']],
            ['IB No', $equipment['ib_no']],
            ['Serial No', $equipment['serial_no']],
            ['Storage', $equipment['hdd']],
            ['RAM', $equipment['ram']],
            ['Processor', $equipment['processor']],
            ['Location', $equipment['location']],
            ['Purchase Date', $equipment['purchase_date']],
            ['Warranty Expiry', $equipment['warranty_expiry']],
            ['Status', $equipment['status']]
        ];

        foreach ($details as $item):
        ?>
            <div class="detail-cell">
                <div class="detail-box">
                    <div class="label"><?= h($item[0]) ?></div>
                    <div class="value"><?= h($item[1]) ?: '-' ?></div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <?php if (!empty($equipment['notes'])): ?>
        <div class="notes">
            <strong>Notes:</strong><br>
            <?= nl2br(h($equipment['notes'])) ?>
        </div>
    <?php endif; ?>
</div>

<div class="section">
    <div class="section-title">Service / Maintenance History</div>

    <?php if ($history->num_rows > 0): ?>

        <table>
            <thead>
                <tr>
                    <th style="width:10%">Date</th>
                    <th style="width:21%">Issue / Observation</th>
                    <th style="width:23%">Action Taken</th>
                    <th style="width:17%">Parts / Software</th>
                    <th style="width:14%">Technician</th>
                    <th style="width:15%">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($r = $history->fetch_assoc()): ?>

                <tr>
                    <td><?= h($r['maintenance_date']) ?></td>
                    <td><?= nl2br(h($r['issue_observation'])) ?></td>
                    <td><?= nl2br(h($r['action_taken'])) ?></td>
                    <td><?= h($r['parts_software']) ?></td>
                    <td><?= h($r['technician']) ?></td>
                    <td><?= h($r['status']) ?></td>
                </tr>

            <?php endwhile; ?>

            </tbody>
        </table>

    <?php else: ?>

        <div style="padding:14px;color:#64748b;">
            No maintenance records available for this equipment.
        </div>

    <?php endif; ?>
</div>

<div class="footer">
    <div class="footer-left">
        NVTI Baddegama • Equipment Asset Management
    </div>
    <div class="footer-right">
        Generated: <?= date('Y-m-d H:i:s') ?>
    </div>
</div>

<div class="no-print">
    <button class="print-btn" onclick="window.print()">
        Export / Save as PDF
    </button>

    <a class="back-btn" href="view_equipment.php?id=<?= $id ?>">
        Back to Equipment
    </a>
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
