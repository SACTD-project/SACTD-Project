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

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="NVTI-Equipment-Search-' . date('Y-m-d-His') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($out, [
    'Item No',
    'Lab',
    'Equipment Type',
    'Qty',
    'Description / Model',
    'IB No',
    'Serial No',
    'Storage',
    'RAM',
    'Processor',
    'Location',
    'Purchase Date',
    'Warranty Expiry',
    'Status',
    'Notes'
]);

$totalRecords = 0;
$totalQty = 0;

while ($r = $result->fetch_assoc()) {
    $qty = max(1, (int)($r['qty'] ?? 1));

    fputcsv($out, [
        $r['itemno'],
        $r['lab_name'],
        $r['type_name'],
        $qty,
        $r['description_model'],
        $r['ib_no'],
        $r['serial_no'],
        $r['hdd'],
        $r['ram'],
        $r['processor'],
        $r['location'],
        $r['purchase_date'],
        $r['warranty_expiry'],
        $r['status'],
        $r['notes']
    ]);

    $totalRecords++;
    $totalQty += $qty;
}

fputcsv($out, []);
fputcsv($out, ['TOTAL RECORDS', $totalRecords]);
fputcsv($out, ['TOTAL QUANTITY', $totalQty]);

fclose($out);
exit;
?>
