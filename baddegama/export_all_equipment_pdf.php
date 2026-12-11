<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Filtered Equipment Register PDF
|--------------------------------------------------------------------------
| Accepts the same filters as complete_equipment_register.php:
| q, lab, type, status
|--------------------------------------------------------------------------
*/

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff){http_response_code(403);exit('403 - Staff account could not be resolved.');}
if(!nvti_is_admin($staff)&&!nvti_is_instructor($staff)&&!nvti_is_office_manager($staff)){
    http_response_code(403);exit('403 - Equipment export is not available for this account.');
}

$q = trim($_GET['q'] ?? '');
$labId = (int)($_GET['lab'] ?? 0);
$typeId = (int)($_GET['type'] ?? 0);
$status = trim($_GET['status'] ?? '');

$allowedStatuses = [
    'Active',
    'Under Maintenance',
    'Damaged',
    'Disposed',
    'Missing'
];

if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$where = [];
$params = [];
$bind = '';

if ($q !== '') {
    $where[] = "(
        e.itemno LIKE ?
        OR e.description_model LIKE ?
        OR e.ib_no LIKE ?
        OR e.serial_no LIKE ?
        OR e.location LIKE ?
        OR e.notes LIKE ?
    )";
    $search = '%' . $q . '%';
    for ($i = 0; $i < 6; $i++) {
        $params[] = $search;
        $bind .= 's';
    }
}

if ($labId > 0) {
    $where[] = 'e.lab_id = ?';
    $params[] = $labId;
    $bind .= 'i';
}

if ($typeId > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $typeId;
    $bind .= 'i';
}

if ($status !== '') {
    $where[] = 'e.status = ?';
    $params[] = $status;
    $bind .= 's';
}

$scope=nvti_equipment_list_permission($con);
if($scope['where']!=='1=1'){
    $where[]=$scope['where'];
    $params=array_merge($params,$scope['params']);
    $bind.=$scope['bind'];
}
$whereSql=$where ? implode(' AND ',$where) : '1=1';

$sql = "
    SELECT
        e.itemno, l.lab_name, t.type_name, e.qty,
        e.description_model, e.ib_no, e.serial_no,
        e.hdd, e.ram, e.processor, e.location,
        e.purchase_date, e.warranty_expiry, e.status
    FROM equipment e
    JOIN labs l ON l.id = e.lab_id
    JOIN equipment_types t ON t.id = e.equipment_type_id
    WHERE $whereSql
    ORDER BY l.lab_name ASC, e.itemno ASC
";

$stmt = $con->prepare($sql);
if (!$stmt) {
    exit('Database Error: ' . htmlspecialchars($con->error));
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$filterParts = [];
if ($q !== '') $filterParts[] = 'Search: ' . $q;
if ($labId > 0) $filterParts[] = 'Laboratory ID: ' . $labId;
if ($typeId > 0) $filterParts[] = 'Equipment Type ID: ' . $typeId;
if ($status !== '') $filterParts[] = 'Status: ' . $status;
$filterText = $filterParts ? implode('  •  ', $filterParts) : 'All Equipment';

function ep_h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Equipment Register</title>
<style>
@page { size:A4 landscape; margin:10mm; }
* { box-sizing:border-box; }
body { font-family:Arial,Helvetica,sans-serif; color:#172b4d; font-size:9px; margin:0; }
.header { text-align:center; border-bottom:2px solid #0f2748; padding-bottom:8px; margin-bottom:8px; }
.header h1 { font-size:17px; margin:0 0 3px; }
.header h2 { font-size:12px; margin:0; color:#475569; }
.meta { color:#64748b; font-size:8px; margin-bottom:8px; }
.filter { background:#f1f5f9; border:1px solid #cbd5e1; padding:5px 7px; margin-bottom:8px; font-size:8px; }
table { width:100%; border-collapse:collapse; table-layout:fixed; }
th { background:#0f172a; color:#fff; padding:5px 3px; border:1px solid #0f172a; font-size:7.5px; }
td { padding:4px 3px; border:1px solid #cbd5e1; vertical-align:top; word-wrap:break-word; }
tr:nth-child(even) td { background:#f8fafc; }
.footer { margin-top:8px; font-size:8px; color:#64748b; display:flex; justify-content:space-between; }
.no-print { text-align:center; margin:15px; }
.no-print button { background:#0f766e; color:#fff; border:0; padding:10px 18px; border-radius:7px; cursor:pointer; }
@media print { .no-print { display:none; } }
</style>
</head>
<body>
<div class="header">
    <h1>NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA</h1>
    <h2>EQUIPMENT ASSET REGISTER</h2>
</div>
<div class="meta">
    Generated: <?= ep_h(date('d M Y, h:i A')) ?>
</div>
<div class="filter">
    <strong>Report Filter:</strong> <?= ep_h($filterText) ?>
</div>

<table>
<thead>
<tr>
<th style="width:9%">Item No</th>
<th style="width:10%">Lab</th>
<th style="width:8%">Type</th>
<th style="width:4%">Qty</th>
<th style="width:11%">Description / Model</th>
<th style="width:7%">IB No</th>
<th style="width:10%">Serial No</th>
<th style="width:8%">Storage</th>
<th style="width:6%">RAM</th>
<th style="width:8%">Processor</th>
<th style="width:8%">Location</th>
<th style="width:6%">Status</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= ep_h($row['itemno']) ?></td>
<td><?= ep_h($row['lab_name']) ?></td>
<td><?= ep_h($row['type_name']) ?></td>
<td style="text-align:center;font-weight:bold;"><?= str_pad((string)((int)($row['qty'] ?? 1)), 2, '0', STR_PAD_LEFT) ?></td>
<td><?= ep_h($row['description_model']) ?></td>
<td><?= ep_h($row['ib_no']) ?></td>
<td><?= ep_h($row['serial_no']) ?></td>
<td><?= ep_h($row['hdd']) ?></td>
<td><?= ep_h($row['ram']) ?></td>
<td><?= ep_h($row['processor']) ?></td>
<td><?= ep_h($row['location']) ?></td>
<td><?= ep_h($row['status']) ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="12" style="text-align:center;padding:15px;">No equipment records match the selected filters.</td></tr>
<?php endif; ?>
</tbody>
</table>

<div class="footer">
<span>NVTI Baddegama • Equipment Management System</span>
<span>Equipment Register • <?= ep_h($filterText) ?></span>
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
<?php $stmt->close(); ?>
