<?php
require '../include/auth.php';

$action = $_POST['action'] ?? '';

$labId      = (int)($_POST['id'] ?? 0);
$labCode    = strtoupper(trim($_POST['lab_code'] ?? ''));
$labName    = trim($_POST['lab_name'] ?? '');
$courseNo   = trim($_POST['course_no'] ?? '');
$location   = trim($_POST['location'] ?? '');
$description = trim($_POST['description'] ?? '');
$status     = (($_POST['status'] ?? 'Active') === 'Inactive') ? 'Inactive' : 'Active';

function redirectLabs($message, $type = 'error') {
    header('Location: ../labs.php?' . http_build_query([$type => $message]));
    exit;
}

function redirectEdit($id, $message, $type = 'error') {
    header('Location: ../lab_edit.php?id=' . (int)$id . '&' . http_build_query([$type => $message]));
    exit;
}

function validateCourse($con, $courseNo, $id = 0) {
    if ($courseNo === '') {
        return true;
    }

    $stmt = $con->prepare("\n        SELECT course_no\n        FROM course\n        WHERE course_no = ?\n          AND status = 'active'\n        LIMIT 1\n    ");

    if (!$stmt) {
        return 'Course validation failed: ' . $con->error;
    }

    $stmt->bind_param('s', $courseNo);
    $stmt->execute();
    $found = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    return $found ? true : 'Selected course is invalid or inactive.';
}

if ($action !== 'create' && $action !== 'update') {
    redirectLabs('Invalid laboratory action.');
}

if ($labCode === '' || $labName === '') {
    if ($action === 'update' && $labId > 0) {
        redirectEdit($labId, 'Lab Code and Lab Name are required.');
    }
    redirectLabs('Lab Code and Lab Name are required.');
}

if ($action === 'update' && $labId <= 0) {
    redirectLabs('Invalid laboratory ID.');
}

/*
 * Lab Code must be unique.
 * During update, exclude the current laboratory itself.
 */
$sql = "SELECT id FROM labs WHERE lab_code = ?";
if ($action === 'update') {
    $sql .= " AND id <> ?";
}
$sql .= " LIMIT 1";

$stmt = $con->prepare($sql);
if (!$stmt) {
    $msg = 'Database error: ' . $con->error;
    $action === 'update' ? redirectEdit($labId, $msg) : redirectLabs($msg);
}

if ($action === 'update') {
    $stmt->bind_param('si', $labCode, $labId);
} else {
    $stmt->bind_param('s', $labCode);
}

$stmt->execute();
$duplicate = $stmt->get_result()->num_rows > 0;
$stmt->close();

if ($duplicate) {
    $msg = 'Lab Code "' . $labCode . '" already exists.';
    $action === 'update' ? redirectEdit($labId, $msg) : redirectLabs($msg);
}

/* Validate selected course. The same course may be used by multiple labs. */
$courseValidation = validateCourse($con, $courseNo, $labId);
if ($courseValidation !== true) {
    $action === 'update'
        ? redirectEdit($labId, $courseValidation)
        : redirectLabs($courseValidation);
}

if ($action === 'create') {
    $stmt = $con->prepare("\n        INSERT INTO labs\n            (lab_code, lab_name, course_no, location, description, status)\n        VALUES\n            (?, ?, NULLIF(?, ''), ?, ?, ?)\n    ");

    if (!$stmt) {
        redirectLabs('Unable to prepare INSERT: ' . $con->error);
    }

    $stmt->bind_param(
        'ssssss',
        $labCode,
        $labName,
        $courseNo,
        $location,
        $description,
        $status
    );

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        redirectLabs('Save failed: ' . $error);
    }

    $stmt->close();

    header('Location: ../labs.php?msg=' . urlencode(
        'Laboratory "' . $labName . '" created successfully.'
    ));
    exit;
}

/* UPDATE */
$stmt = $con->prepare("\n    UPDATE labs\n    SET\n        lab_code = ?,\n        lab_name = ?,\n        course_no = NULLIF(?, ''),\n        location = ?,\n        description = ?,\n        status = ?\n    WHERE id = ?\n    LIMIT 1\n");

if (!$stmt) {
    redirectEdit($labId, 'Unable to prepare UPDATE: ' . $con->error);
}

$stmt->bind_param(
    'ssssssi',
    $labCode,
    $labName,
    $courseNo,
    $location,
    $description,
    $status,
    $labId
);

if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    redirectEdit($labId, 'Update failed: ' . $error);
}

$changed = $stmt->affected_rows;
$stmt->close();

header('Location: ../labs.php?msg=' . urlencode(
    $changed >= 0
        ? 'Laboratory "' . $labName . '" updated successfully.'
        : 'Laboratory updated.'
));
exit;
?>
