<?php
/* TEMPORARY DIAGNOSTIC - remove after testing */
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: text/html; charset=UTF-8');

echo '<h2>Maintenance Diagnostic</h2>';

echo '<p>PHP: '.htmlspecialchars(PHP_VERSION).'</p>';

echo '<p>Step 1: starting...</p>';

try {
    require 'include/auth.php';
    echo '<p style="color:green">Step 2: auth.php loaded.</p>';
} catch (Throwable $e) {
    echo '<pre style="color:red">AUTH ERROR: '.htmlspecialchars($e->getMessage())."\n".htmlspecialchars($e->getFile()).':'.$e->getLine().'</pre>';
    exit;
}

if (!isset($con) || !($con instanceof mysqli)) {
    echo '<p style="color:red">$con is not a mysqli connection.</p>';
    exit;
}
echo '<p style="color:green">Step 3: database connection exists.</p>';

equipment_id:
$equipment_id = (int)($_GET['equipment_id'] ?? 0);
echo '<p>Equipment ID: '.htmlspecialchars((string)$equipment_id).'</p>';
if ($equipment_id <= 0) exit('<p style="color:red">Invalid equipment ID.</p>');

$sql = "SELECT e.*, l.lab_name, l.lab_code, o.office_name, o.office_code, o.office_type, t.type_name, t.type_code
        FROM equipment e
        LEFT JOIN labs l ON l.id=e.lab_id
        LEFT JOIN offices o ON o.id=e.office_id
        INNER JOIN equipment_types t ON t.id=e.equipment_type_id
        WHERE e.id=? LIMIT 1";

$stmt = $con->prepare($sql);
if (!$stmt) {
    echo '<pre style="color:red">PREPARE ERROR: '.htmlspecialchars($con->error).'</pre>';
    exit;
}
echo '<p style="color:green">Step 4: equipment query prepared.</p>';

if (!$stmt->bind_param('i',$equipment_id)) {
    echo '<pre style="color:red">BIND ERROR: '.htmlspecialchars($stmt->error).'</pre>';
    exit;
}
if (!$stmt->execute()) {
    echo '<pre style="color:red">EXECUTE ERROR: '.htmlspecialchars($stmt->error).'</pre>';
    exit;
}
echo '<p style="color:green">Step 5: equipment query executed.</p>';

$result = $stmt->get_result();
if (!$result) {
    echo '<pre style="color:red">get_result ERROR: '.htmlspecialchars($stmt->error).'</pre>';
    exit;
}
$equipment = $result->fetch_assoc();
$stmt->close();

if (!$equipment) {
    echo '<p style="color:red">Equipment ID not found.</p>';
    exit;
}

echo '<h3>Equipment found</h3><pre>'.htmlspecialchars(print_r($equipment,true)).'</pre>';

echo '<p style="color:green">Step 6: equipment loading works.</p>';

$hsql = "SELECT id, maintenance_date, issue_observation, action_taken, parts_software, technician, status, remarks
         FROM equipment_maintenance WHERE equipment_id=? ORDER BY maintenance_date DESC, id DESC";
$hs = $con->prepare($hsql);
if (!$hs) {
    echo '<pre style="color:red">MAINTENANCE PREPARE ERROR: '.htmlspecialchars($con->error).'</pre>';
    exit;
}
if (!$hs->bind_param('i',$equipment_id) || !$hs->execute()) {
    echo '<pre style="color:red">MAINTENANCE EXECUTE/BIND ERROR: '.htmlspecialchars($hs->error).'</pre>';
    exit;
}
$hr = $hs->get_result();
echo '<p style="color:green">Step 7: maintenance history query works. Records: '.(int)$hr->num_rows.'</p>';
$hs->close();

echo '<h3 style="color:green">DIAGNOSTIC PASSED</h3>';
?>
