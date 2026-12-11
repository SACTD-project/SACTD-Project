<?php
/**
 * NVTI Baddegama - Maintenance Action Handler
 * Fixed:
 * - Save -> returns to maintenance.php with equipment_id
 * - Delete -> returns to maintenance.php with equipment_id
 * - No public /equipment redirect
 * - Safer redirects and clearer error handling
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require '../include/auth.php';
require_once '../include/equipment_permission.php';

$staff = nvti_current_staff($con);
if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);

if (!$isAdmin && !$isInstructor) {
    http_response_code(403);
    exit('403 - Maintenance access denied.');
}

function maintenance_scope_allowed($con, $equipment_id) {
    $staff = nvti_current_staff($con);
    if (!$staff) return false;

    if (nvti_is_admin($staff)) {
        return true;
    }

    if (!nvti_is_instructor($staff)) {
        return false;
    }

    $stmt = $con->prepare(
        "SELECT 1
         FROM equipment e
         INNER JOIN instructor_labs il
           ON il.lab_id = e.lab_id
          AND il.staff_id = ?
          AND il.status = 'active'
         WHERE e.id = ?
         LIMIT 1"
    );

    if (!$stmt) return false;

    $stmt->bind_param('si', $staff['staff_id'], $equipment_id);
    $stmt->execute();
    $ok = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    return $ok;
}


/**
 * Redirect safely even if an included file has already sent output.
 */
function maintenance_redirect($url)
{
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }

    echo '<!doctype html><html><head>';
    echo '<meta http-equiv="refresh" content="0;url=' .
         htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
    echo '</head><body>';
    echo '<p>Saving completed. Redirecting...</p>';
    echo '<script>window.location.replace(' .
         json_encode($url) . ');</script>';
    echo '</body></html>';
    exit;
}

/**
 * Return a readable error instead of a blank page.
 */
function maintenance_error($title, $message)
{
    http_response_code(500);

    echo '<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>' . htmlspecialchars($title) . '</title>
<style>
body{font-family:Arial,sans-serif;background:#f1f5f9;padding:40px;color:#0f172a}
.card{max-width:760px;margin:auto;background:#fff;border-radius:14px;padding:28px;
      box-shadow:0 10px 30px rgba(0,0,0,.08)}
h2{margin-top:0;color:#b91c1c}
.msg{background:#fef2f2;border:1px solid #fecaca;padding:14px;border-radius:10px}
a{display:inline-block;margin-top:18px;background:#0f766e;color:#fff;padding:10px 16px;
  border-radius:8px;text-decoration:none}
</style>
</head>
<body>
<div class="card">
<h2>' . htmlspecialchars($title) . '</h2>
<div class="msg">' . htmlspecialchars($message) . '</div>
<a href="../maintenance.php">Back to Maintenance</a>
</div>
</body>
</html>';
    exit;
}

$action = $_POST['action'] ?? '';

/* ============================================================
   SAVE MAINTENANCE
   ============================================================ */
if ($action === 'save') {

    $equipment_id = (int)($_POST['equipment_id'] ?? 0);

    if (!maintenance_scope_allowed($con, $equipment_id)) {
        http_response_code(403);
        exit('403 - You do not have permission to manage maintenance for this equipment.');
    }


    $maintenance_date = trim($_POST['maintenance_date'] ?? '');
    if ($maintenance_date === '') {
        $maintenance_date = date('Y-m-d');
    }

    $issue_observation = trim($_POST['issue_observation'] ?? '');
    $action_taken      = trim($_POST['action_taken'] ?? '');
    $parts_software    = trim($_POST['parts_software'] ?? '');
    $technician        = trim($_POST['technician'] ?? '');
    $maintenance_cost = max(0, (float)($_POST['maintenance_cost'] ?? 0));
    $status            = trim($_POST['status'] ?? 'Completed');
    $remarks           = trim($_POST['remarks'] ?? '');

    if ($equipment_id <= 0) {
        maintenance_error('Invalid Equipment', 'Equipment ID is missing.');
    }

    /* Confirm equipment exists. */
    $check = $con->prepare(
        'SELECT id FROM equipment WHERE id = ? LIMIT 1'
    );

    if (!$check) {
        maintenance_error('Database Error', $con->error);
    }

    $check->bind_param('i', $equipment_id);

    if (!$check->execute()) {
        $err = $check->error;
        $check->close();
        maintenance_error('Database Error', $err);
    }

    $result = $check->get_result();

    if (!$result || $result->num_rows === 0) {
        $check->close();
        maintenance_error(
            'Equipment Not Found',
            'Equipment ID ' . $equipment_id . ' does not exist.'
        );
    }

    $check->close();

    /* Insert maintenance record. */
    $stmt = $con->prepare(
        'INSERT INTO equipment_maintenance
        (
            equipment_id,
            maintenance_date,
            issue_observation,
            action_taken,
            parts_software,
            technician,
            maintenance_cost,
            status,
            remarks
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    if (!$stmt) {
        maintenance_error('SQL Prepare Error', $con->error);
    }

    $stmt->bind_param(
        'isssssdss',
        $equipment_id,
        $maintenance_date,
        $issue_observation,
        $action_taken,
        $parts_software,
        $technician,
        $maintenance_cost,
        $status,
        $remarks
    );

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        maintenance_error('SQL Execute Error', $err);
    }

    $stmt->close();

    maintenance_redirect(
        '../maintenance.php?equipment_id=' .
        $equipment_id .
        '&msg=' . rawurlencode('Maintenance record added successfully')
    );
}

/* ============================================================
   DELETE MAINTENANCE
   ============================================================ */
/* ============================================================
   UPDATE MAINTENANCE
   ============================================================ */
if ($action === 'update') {

    $id = (int)($_POST['id'] ?? 0);
    $equipment_id = (int)($_POST['equipment_id'] ?? 0);

    if ($id <= 0) {
        maintenance_error('Invalid Record', 'Maintenance record ID is missing.');
    }

    if ($equipment_id <= 0) {
        maintenance_error('Invalid Equipment', 'Equipment ID is missing.');
    }

    if (!maintenance_scope_allowed($con, $equipment_id)) {
        maintenance_error(
            'Permission Denied',
            'You do not have permission to edit maintenance for this equipment.'
        );
    }

    $maintenance_date = trim($_POST['maintenance_date'] ?? date('Y-m-d'));
    $issue_observation = trim($_POST['issue_observation'] ?? '');
    $action_taken = trim($_POST['action_taken'] ?? '');
    $parts_software = trim($_POST['parts_software'] ?? '');
    $technician = trim($_POST['technician'] ?? '');
    $maintenance_cost = max(0, (float)($_POST['maintenance_cost'] ?? 0));
    $status = trim($_POST['status'] ?? 'Completed');
    $remarks = trim($_POST['remarks'] ?? '');

    $allowed_status = ['Completed','Pending','Follow-up Required','Out of Service'];
    if (!in_array($status, $allowed_status, true)) {
        $status = 'Completed';
    }

    $stmt = $con->prepare(
        'UPDATE equipment_maintenance
         SET maintenance_date=?,
             issue_observation=?,
             action_taken=?,
             parts_software=?,
             technician=?,
             maintenance_cost=?,
             status=?,
             remarks=?
         WHERE id=? AND equipment_id=?
         LIMIT 1'
    );

    if (!$stmt) {
        maintenance_error('SQL Prepare Error', $con->error);
    }

    $stmt->bind_param(
        'sssssdssii',
        $maintenance_date,
        $issue_observation,
        $action_taken,
        $parts_software,
        $technician,
        $maintenance_cost,
        $status,
        $remarks,
        $id,
        $equipment_id
    );

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        maintenance_error('Update Error', $err);
    }

    $stmt->close();

    maintenance_redirect(
        '../maintenance.php?equipment_id=' .
        $equipment_id .
        '&msg=' . rawurlencode('Maintenance record updated successfully')
    );
}

if ($action === 'delete') {

    $id = (int)($_POST['id'] ?? 0);
    $equipment_id = (int)($_POST['equipment_id'] ?? 0);

    if ($id <= 0) {
        maintenance_error('Invalid Record', 'Maintenance record ID is missing.');
    }

    if ($equipment_id <= 0) {
        maintenance_error('Invalid Equipment', 'Equipment ID is missing.');
    }

    if (!maintenance_scope_allowed($con, $equipment_id)) {
        maintenance_error(
            'Permission Denied',
            'You do not have permission to delete maintenance for this equipment.'
        );
    }

    $stmt = $con->prepare(
        'DELETE FROM equipment_maintenance
         WHERE id = ? AND equipment_id = ?
         LIMIT 1'
    );

    if (!$stmt) {
        maintenance_error('Database Error', $con->error);
    }

    $stmt->bind_param('ii', $id, $equipment_id);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        maintenance_error('Delete Error', $err);
    }

    $stmt->close();

    maintenance_redirect(
        '../maintenance.php?equipment_id=' .
        $equipment_id .
        '&msg=' . rawurlencode('Maintenance record deleted successfully')
    );
}

/* Unknown action. */
maintenance_redirect('../maintenance.php');
?>