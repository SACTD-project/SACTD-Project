<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Save Office / Store Staff Assignment
| STEP 2
|--------------------------------------------------------------------------
*/

require '../include/auth.php';
require '../include/equipment_permission.php';

nvti_require_admin($con);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../office_assignment.php');
    exit;
}

$staffId = trim((string)($_POST['staff_id'] ?? ''));
$officeIds = $_POST['office_ids'] ?? [];

if ($staffId === '') {
    header('Location: ../office_assignment.php?error=' . urlencode('Invalid staff member.'));
    exit;
}

if (!is_array($officeIds)) {
    $officeIds = [];
}

$cleanIds = [];
foreach ($officeIds as $id) {
    $id = (int)$id;
    if ($id > 0 && !in_array($id, $cleanIds, true)) {
        $cleanIds[] = $id;
    }
}

/* Confirm active Management Assistant. */
$check = $con->prepare("
    SELECT staff_id
    FROM staff
    WHERE staff_id=?
      AND status='active'
      AND (
          LOWER(TRIM(position)) LIKE '%management assistant%'
          OR LOWER(TRIM(position)) LIKE '%assistant instructor%'
      )
    LIMIT 1
");

if (!$check) {
    header('Location: ../office_assignment.php?error=' . urlencode('Database error.'));
    exit;
}

$check->bind_param('s', $staffId);
$check->execute();
$okStaff = $check->get_result()->num_rows === 1;
$check->close();

if (!$okStaff) {
    header('Location: ../office_assignment.php?error=' . urlencode('Management Assistant / Assistant Instructor account not found.'));
    exit;
}

/* Validate selected active offices/stores. */
$validIds = [];

if ($cleanIds) {

    $stmt = $con->prepare("
        SELECT id
        FROM offices
        WHERE id=?
          AND status='Active'
        LIMIT 1
    ");

    if (!$stmt) {
        header('Location: ../office_assignment.php?error=' . urlencode('Database error.'));
        exit;
    }

    foreach ($cleanIds as $officeId) {
        $stmt->bind_param('i', $officeId);
        $stmt->execute();

        if ($stmt->get_result()->num_rows === 1) {
            $validIds[] = $officeId;
        }
    }

    $stmt->close();
}

/*
 * Replace this staff member's active assignments.
 * Existing inactive history is preserved.
 */
$con->begin_transaction();

try {

    $deactivate = $con->prepare("
        UPDATE staff_offices
        SET status='inactive', updated_at=CURRENT_TIMESTAMP
        WHERE staff_id=?
          AND status='active'
    ");

    if (!$deactivate) {
        throw new Exception($con->error);
    }

    $deactivate->bind_param('s', $staffId);
    if (!$deactivate->execute()) {
        throw new Exception($deactivate->error);
    }
    $deactivate->close();

    if ($validIds) {

        $insert = $con->prepare("
            INSERT INTO staff_offices
                (staff_id, office_id, status)
            VALUES
                (?, ?, 'active')
            ON DUPLICATE KEY UPDATE
                status='active',
                updated_at=CURRENT_TIMESTAMP
        ");

        if (!$insert) {
            throw new Exception($con->error);
        }

        foreach ($validIds as $officeId) {

            $insert->bind_param('si', $staffId, $officeId);

            if (!$insert->execute()) {
                throw new Exception($insert->error);
            }
        }

        $insert->close();
    }

    $con->commit();

    header(
        'Location: ../office_assignment.php?msg=' .
        urlencode('Office / Store assignment updated successfully.')
    );
    exit;

} catch (Exception $e) {

    $con->rollback();

    header(
        'Location: ../office_assignment.php?error=' .
        urlencode('Assignment failed: '.$e->getMessage())
    );
    exit;
}
