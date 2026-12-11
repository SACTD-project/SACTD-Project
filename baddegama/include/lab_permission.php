<?php
/*
 * Include this AFTER include/auth.php on pages that need lab permission.
 *
 * Admin staff: access all labs.
 * Instructor/Senior Instructor: access only labs assigned in instructor_labs.
 */
function userCanAccessLab($con, $labId) {

    $labId = (int)$labId;
    if ($labId <= 0) return false;

    $staffId = $_SESSION['staff_id']
        ?? $_SESSION['user_staff_id']
        ?? $_SESSION['admin_staff_id']
        ?? '';

    $role = $_SESSION['type']
        ?? $_SESSION['user_type']
        ?? $_SESSION['role']
        ?? '';

    $staffId = trim((string)$staffId);
    $role = strtolower(trim((string)$role));

    if ($staffId === '') return false;

    if (in_array($role, ['admin','staff','admin_staff'], true)) {
        return true;
    }

    $stmt = $con->prepare("SELECT id FROM instructor_labs
                           WHERE staff_id=? AND lab_id=? AND status='active'
                           LIMIT 1");
    if (!$stmt) return false;

    $stmt->bind_param('si', $staffId, $labId);
    $stmt->execute();
    $allowed = (bool)$stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $allowed;
}
?>
