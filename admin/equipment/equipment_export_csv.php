<?php

require 'include/auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die('Invalid equipment ID.');
}

/*
|--------------------------------------------------------------------------
| Equipment
|--------------------------------------------------------------------------
*/

$stmt = $con->prepare(
    "SELECT
        e.itemno,
        l.lab_name,
        t.type_name,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.hdd,
        e.ram,
        e.processor,
        e.location,
        e.purchase_date,
        e.warranty_expiry,
        e.status
     FROM equipment e
     JOIN labs l ON l.id = e.lab_id
     JOIN equipment_types t ON t.id = e.equipment_type_id
     WHERE e.id = ?"
);

if (!$stmt) {
    die("Database Error: " . htmlspecialchars($con->error));
}

$stmt->bind_param("i", $id);
$stmt->execute();

$equipment = $stmt->get_result()->fetch_assoc();

if (!$equipment) {
    die("Equipment not found.");
}

/*
|--------------------------------------------------------------------------
| Maintenance
|--------------------------------------------------------------------------
*/

$m = $con->prepare(
    "SELECT
        maintenance_date,
        issue_observation,
        action_taken,
        parts_software,
        technician,
        status,
        remarks
     FROM equipment_maintenance
     WHERE equipment_id = ?
     ORDER BY maintenance_date DESC, id DESC"
);

if (!$m) {
    die("Maintenance Database Error: " . htmlspecialchars($con->error));
}

$m->bind_param("i", $id);
$m->execute();

$history = $m->get_result();

/*
|--------------------------------------------------------------------------
| CSV Headers
|--------------------------------------------------------------------------
*/

$filename = preg_replace(
    '/[^A-Za-z0-9_-]/',
    '_',
    $equipment['itemno']
) . '_equipment_report.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

/* UTF-8 BOM for Excel */
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

/*
|--------------------------------------------------------------------------
| Equipment Section
|--------------------------------------------------------------------------
*/

fputcsv($output, ['EQUIPMENT INFORMATION']);

fputcsv($output, ['Item No', $equipment['itemno']]);
fputcsv($output, ['Lab', $equipment['lab_name']]);
fputcsv($output, ['Type', $equipment['type_name']]);
fputcsv($output, ['Description / Model', $equipment['description_model']]);
fputcsv($output, ['IB No', $equipment['ib_no']]);
fputcsv($output, ['Serial No', $equipment['serial_no']]);
fputcsv($output, ['HDD', $equipment['hdd']]);
fputcsv($output, ['RAM', $equipment['ram']]);
fputcsv($output, ['Processor', $equipment['processor']]);
fputcsv($output, ['Location', $equipment['location']]);
fputcsv($output, ['Purchase Date', $equipment['purchase_date']]);
fputcsv($output, ['Warranty', $equipment['warranty_expiry']]);
fputcsv($output, ['Status', $equipment['status']]);

fputcsv($output, []);

/*
|--------------------------------------------------------------------------
| Maintenance Section
|--------------------------------------------------------------------------
*/

fputcsv($output, ['SERVICE / MAINTENANCE HISTORY']);

fputcsv($output, [
    'Date',
    'Issue / Observation',
    'Action Taken',
    'Parts / Software',
    'Technician',
    'Status',
    'Remarks'
]);

while ($row = $history->fetch_assoc()) {
    fputcsv($output, [
        $row['maintenance_date'],
        $row['issue_observation'],
        $row['action_taken'],
        $row['parts_software'],
        $row['technician'],
        $row['status'],
        $row['remarks']
    ]);
}

fclose($output);
exit;
?>
