<?php
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

header('Content-Type: text/html; charset=UTF-8');

echo '<div style="font-family:Arial,sans-serif;max-width:900px;margin:30px auto;line-height:1.5">';
echo '<h2>Maintenance Header Diagnostic</h2>';

echo '<p><b>PHP:</b> '.htmlspecialchars(PHP_VERSION).'</p>';
echo '<p>Step 1: starting...</p>';

try {
    require 'include/auth.php';
    echo '<p style="color:green"><b>Step 2:</b> auth.php loaded.</p>';
} catch (Throwable $e) {
    echo '<div style="background:#fee2e2;padding:12px"><b>AUTH ERROR</b><pre>'.htmlspecialchars($e->getMessage())."\n".htmlspecialchars($e->getFile()).':'.$e->getLine().'</pre></div></div>';
    exit;
}

if (!isset($con) || !($con instanceof mysqli)) {
    echo '<p style="color:red"><b>DATABASE ERROR:</b> $con is not a mysqli connection.</p></div>';
    exit;
}
echo '<p style="color:green"><b>Step 3:</b> database connection exists.</p>';

$equipment_id = (int)($_GET['equipment_id'] ?? 0);
echo '<p><b>Equipment ID:</b> '.(int)$equipment_id.'</p>';

$stmt = $con->prepare("SELECT e.*, l.lab_name, l.lab_code, o.office_name, o.office_code, o.office_type, t.type_name, t.type_code FROM equipment e LEFT JOIN labs l ON l.id=e.lab_id LEFT JOIN offices o ON o.id=e.office_id INNER JOIN equipment_types t ON t.id=e.equipment_type_id WHERE e.id=? LIMIT 1");
if (!$stmt) {
    echo '<div style="background:#fee2e2;padding:12px"><b>PREPARE ERROR:</b> '.htmlspecialchars($con->error).'</div></div>';
    exit;
}
echo '<p style="color:green"><b>Step 4:</b> equipment query prepared.</p>';
$stmt->bind_param('i',$equipment_id);
if (!$stmt->execute()) {
    echo '<div style="background:#fee2e2;padding:12px"><b>EXECUTE ERROR:</b> '.htmlspecialchars($stmt->error).'</div></div>';
    exit;
}
echo '<p style="color:green"><b>Step 5:</b> equipment query executed.</p>';
$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$equipment) {
    echo '<p style="color:red"><b>Equipment not found.</b></p></div>';
    exit;
}
echo '<p style="color:green"><b>Step 6:</b> equipment loaded.</p>';

$stmt = $con->prepare("SELECT id, maintenance_date, issue_observation, action_taken, parts_software, technician, status, remarks FROM equipment_maintenance WHERE equipment_id=? ORDER BY maintenance_date DESC, id DESC");
if (!$stmt) {
    echo '<div style="background:#fee2e2;padding:12px"><b>MAINTENANCE PREPARE ERROR:</b> '.htmlspecialchars($con->error).'</div></div>';
    exit;
}
$stmt->bind_param('i',$equipment_id);
if (!$stmt->execute()) {
    echo '<div style="background:#fee2e2;padding:12px"><b>MAINTENANCE EXECUTE ERROR:</b> '.htmlspecialchars($stmt->error).'</div></div>';
    exit;
}
$count = $stmt->get_result()->num_rows;
$stmt->close();
echo '<p style="color:green"><b>Step 7:</b> maintenance history query works. Records: '.(int)$count.'</p>';

echo '<p><b>Step 8: loading include/header.php...</b></p>';
try {
    require 'include/header.php';
    echo '<div style="margin:20px;padding:20px;border:2px solid #16a34a;border-radius:10px;background:#f0fdf4">';
    echo '<h3 style="color:#15803d">HEADER PASSED</h3>';
    echo '<p>include/header.php loaded successfully. The 500 error is NOT caused by auth.php, the equipment query, maintenance query, or header.php.</p>';
    echo '</div>';
} catch (Throwable $e) {
    echo '<div style="margin:20px;padding:20px;border:2px solid #dc2626;border-radius:10px;background:#fef2f2">';
    echo '<h3 style="color:#b91c1c">HEADER ERROR</h3>';
    echo '<pre>'.htmlspecialchars($e->getMessage())."\nFile: ".htmlspecialchars($e->getFile())."\nLine: ".(int)$e->getLine().'</pre>';
    echo '</div>';
}

echo '</div>';
