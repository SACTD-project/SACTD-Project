<?php
/*
|--------------------------------------------------------------------------
| NVTI Equipment Permission - LAB + OFFICE / STORE
|--------------------------------------------------------------------------
| Existing Instructor -> Lab permission is preserved.
| New Office/Store permission is based on staff_offices.
|
| Admin      -> all equipment
| Instructor -> assigned labs only
| Management Assistant / Assistant Instructor
|            -> assigned offices/stores only
|
| A user may have both lab and office assignments.
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/connection.php';

function nvti3_current_staff($con) {
    if (function_exists('nvti_current_staff')) {
        return nvti_current_staff($con);
    }

    if (($_SESSION['bdg_role'] ?? '') === 'admin') {
        return [
            'id' => 0,
            'staff_id' => (string)($_SESSION['bdg_staff_id'] ?? ''),
            'first_name' => '',
            'last_name' => '',
            'position' => 'Admin Staff',
            'type' => 'admin',
            'status' => 'active'
        ];
    }

    $sid = trim((string)($_SESSION['bdg_staff_id'] ?? ''));
    if ($sid === '') {
        return null;
    }

    $s = $con->prepare("
        SELECT id, staff_id, first_name, last_name, email,
               position, type, status
        FROM staff
        WHERE staff_id=?
          AND status='active'
        LIMIT 1
    ");

    if (!$s) return null;

    $s->bind_param('s', $sid);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $s->close();

    return $row ?: null;
}

function nvti3_is_admin($staff) {
    return $staff && strtolower(trim((string)($staff['type'] ?? ''))) === 'admin';
}

function nvti3_is_office_manager($staff) {
    if (!$staff) return false;

    $position = strtolower(trim((string)($staff['position'] ?? '')));

    return strpos($position, 'management assistant') !== false
        || strpos($position, 'assistant instructor') !== false;
}

function nvti3_has_office_access($con, $staffId, $officeId) {
    $staffId = trim((string)$staffId);
    $officeId = (int)$officeId;

    if ($staffId === '' || $officeId < 1) return false;

    $s = $con->prepare("
        SELECT so.id
        FROM staff_offices so
        INNER JOIN offices o
                ON o.id=so.office_id
               AND o.status='Active'
        WHERE so.staff_id=?
          AND so.office_id=?
          AND so.status='active'
        LIMIT 1
    ");

    if (!$s) return false;

    $s->bind_param('si', $staffId, $officeId);
    $s->execute();
    $ok = $s->get_result()->num_rows === 1;
    $s->close();

    return $ok;
}

function nvti3_has_lab_access($con, $staffId, $labId) {
    $staffId = trim((string)$staffId);
    $labId = (int)$labId;

    if ($staffId === '' || $labId < 1) return false;

    $s = $con->prepare("
        SELECT il.id
        FROM instructor_labs il
        INNER JOIN labs l
                ON l.id=il.lab_id
               AND l.status='Active'
        WHERE il.staff_id=?
          AND il.lab_id=?
          AND il.status='active'
        LIMIT 1
    ");

    if (!$s) return false;

    $s->bind_param('si', $staffId, $labId);
    $s->execute();
    $ok = $s->get_result()->num_rows === 1;
    $s->close();

    return $ok;
}

function nvti3_can_access_equipment($con, $equipmentId) {
    $equipmentId = (int)$equipmentId;
    if ($equipmentId < 1) return false;

    $staff = nvti3_current_staff($con);
    if (!$staff) return false;

    if (nvti3_is_admin($staff)) return true;

    $sid = (string)$staff['staff_id'];

    /*
     * LAB permission:
     * Existing Instructor -> Lab logic remains authoritative.
     */
    if (nvti3_has_lab_access($con, $sid, 0)) {
        // no-op; kept intentionally so the lab helper remains isolated
    }

    $s = $con->prepare("
        SELECT e.id
        FROM equipment e
        WHERE e.id=?
          AND (
              (
                  e.lab_id IS NOT NULL
                  AND e.lab_id > 0
                  AND EXISTS (
                      SELECT 1
                      FROM instructor_labs il
                      WHERE il.staff_id=?
                        AND il.lab_id=e.lab_id
                        AND il.status='active'
                  )
              )
              OR
              (
                  e.office_id IS NOT NULL
                  AND e.office_id > 0
                  AND EXISTS (
                      SELECT 1
                      FROM staff_offices so
                      INNER JOIN offices o
                              ON o.id=so.office_id
                             AND o.status='Active'
                      WHERE so.staff_id=?
                        AND so.office_id=e.office_id
                        AND so.status='active'
                  )
              )
          )
        LIMIT 1
    ");

    if (!$s) return false;

    $s->bind_param('iss', $equipmentId, $sid, $sid);
    $s->execute();
    $ok = $s->get_result()->num_rows === 1;
    $s->close();

    return $ok;
}

function nvti3_require_equipment_access($con, $equipmentId) {
    if (!nvti3_can_access_equipment($con, $equipmentId)) {
        http_response_code(403);
        exit('403 - You do not have permission to access this equipment.');
    }
}

function nvti3_equipment_scope_sql($staff) {
    if (!$staff) {
        return [
            'where' => '1=0',
            'params' => [],
            'bind' => ''
        ];
    }

    if (nvti3_is_admin($staff)) {
        return [
            'where' => '1=1',
            'params' => [],
            'bind' => ''
        ];
    }

    $sid = (string)$staff['staff_id'];

    return [
        'where' => "(
            EXISTS (
                SELECT 1
                FROM instructor_labs ilp
                WHERE ilp.staff_id=?
                  AND ilp.lab_id=e.lab_id
                  AND ilp.status='active'
            )
            OR
            EXISTS (
                SELECT 1
                FROM staff_offices sop
                INNER JOIN offices op
                        ON op.id=sop.office_id
                       AND op.status='Active'
                WHERE sop.staff_id=?
                  AND sop.office_id=e.office_id
                  AND sop.status='active'
            )
        )",
        'params' => [$sid, $sid],
        'bind' => 'ss'
    ];
}
?>