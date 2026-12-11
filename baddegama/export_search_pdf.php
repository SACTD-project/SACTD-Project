<?php
require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);
if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);

if (!$isAdmin && !$isInstructor) {
    http_response_code(403);
    exit('403 - Export access denied.');
}

/*
 * Admin  -> all equipment
 * Instructor -> equipment in active instructor_labs only
 */
$permission = nvti_equipment_list_permission($con);
$permissionJoin = $permission['join'];
$permissionWhere = $permission['where'];
$permissionParams = $permission['params'];
$permissionBind = $permission['bind'];


$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

$where = [$permissionWhere];
$params = $permissionParams;
$bind = $permissionBind;

if ($q !== '') {
    $where[] = '(e.itemno LIKE ? OR e.description_model LIKE ? OR e.serial_no LIKE ? OR e.ib_no LIKE ?)';
    $v = '%' . $q . '%';
    $params = [$v, $v, $v, $v];
    $bind = 'ssss';
}

if ($lab > 0) {
    $where[] = 'e.lab_id = ?';
    $params[] = $lab;
    $bind .= 'i';
}

if ($type > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $type;
    $bind .= 'i';
}

$sql = "SELECT e.*, l.lab_name, t.type_name
        FROM equipment e
        JOIN labs l ON l.id = e.lab_id
        JOIN equipment_types t ON t.id = e.equipment_type_id
        $permissionJoin";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY e.itemno ASC';

$stmt = $con->prepare($sql);

if (!$stmt) {
    die('Database error: ' . $con->error);
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$labText = 'All Labs';
$typeText = 'All Types';

if ($lab > 0) {
    $s = $con->prepare('SELECT lab_name FROM labs WHERE id=?');
    $s->bind_param('i', $lab);
    $s->execute();
    $x = $s->get_result()->fetch_assoc();
    $labText = $x['lab_name'] ?? 'Selected Lab';
}

if ($type > 0) {
    $s = $con->prepare('SELECT type_name FROM equipment_types WHERE id=?');
    $s->bind_param('i', $type);
    $s->execute();
    $x = $s->get_result()->fetch_assoc();
    $typeText = $x['type_name'] ?? 'Selected Type';
}

$totalRecords = 0;
$totalQty = 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>NVTI Baddegama - Equipment Search Report</title>
<style>
@page { size: A4 landscape; margin: 9mm; }
* { box-sizing:border-box; }
body { font-family:Arial,sans-serif; color:#172b4d; font-size:8px; margin:0; }
.header { text-align:center; border-bottom:2px solid #0f2748; padding-bottom:7px; margin-bottom:7px; }
.header h1 { margin:0 0 3px; font-size:16px; }
.header h2 { margin:0; font-size:11px; color:#475569; }
.filter { background:#f1f5f9; border:1px solid #cbd5e1; padding:5px 7px; margin-bottom:7px; }
table { width:100%; border-collapse:collapse; table-layout:fixed; }
th { background:#0f172a; color:white; padding:5px 3px; border:1px solid #0f172a; font-size:7px; }
td { padding:4px 3px; border:1px solid #cbd5e1; vertical-align:top; word-wrap:break-word; }
tr:nth-child(even) td { background:#f8fafc; }
.summary { margin-top:7px; font-weight:bold; }
.no-print { text-align:center; margin:15px; }
.no-print button { background:#0f766e; color:white; border:0; padding:9px 18px; border-radius:6px; }
@media print { .no-print { display:none; } }
</style>
</head>
<body>

<div class="header">
    <h1>NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA</h1>
    <h2>EQUIPMENT ASSET REGISTER — SEARCH RESULT</h2>
</div>

<div class="filter">
    <strong>Search:</strong> <?= htmlspecialchars($q !== '' ? $q : 'All Equipment') ?>
    &nbsp; | &nbsp;
    <strong>Lab:</strong> <?= htmlspecialchars($labText) ?>
    &nbsp; | &nbsp;
    <strong>Type:</strong> <?= htmlspecialchars($typeText) ?>
    &nbsp; | &nbsp;
    <strong>Date:</strong> <?= date('Y-m-d H:i') ?>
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
<th style="width:9%">Location</th>
<th style="width:6%">Status</th>
</tr>
</thead>
<tbody>

<?php while ($r = $result->fetch_assoc()): ?>
<?php
$qty = max(1, (int)($r['qty'] ?? 1));
$totalRecords++;
$totalQty += $qty;
?>
<tr>
<td><?= htmlspecialchars($r['itemno']) ?></td>
<td><?= htmlspecialchars($r['lab_name']) ?></td>
<td><?= htmlspecialchars($r['type_name']) ?></td>
<td style="text-align:center;font-weight:bold"><?= $qty ?></td>
<td><?= htmlspecialchars($r['description_model']) ?></td>
<td><?= htmlspecialchars($r['ib_no']) ?></td>
<td><?= htmlspecialchars($r['serial_no']) ?></td>
<td><?= htmlspecialchars($r['hdd']) ?></td>
<td><?= htmlspecialchars($r['ram']) ?></td>
<td><?= htmlspecialchars($r['processor']) ?></td>
<td><?= htmlspecialchars($r['location']) ?></td>
<td><?= htmlspecialchars($r['status']) ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<div class="summary">
    Total Records: <?= $totalRecords ?> &nbsp;&nbsp;&nbsp;
    Total Quantity: <?= $totalQty ?>
</div>

<div class="no-print">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<script>
window.onload = function () {
    setTimeout(function () { window.print(); }, 400);
};
</script>
</body>
</html>
