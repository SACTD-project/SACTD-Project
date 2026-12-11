<?php

require '../include/auth.php';
require '../include/equipment_permission.php';

$staff = nvti_current_staff($con);
if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$action = $_POST['action'] ?? '';

function eq_redirect($u) {
    header('Location: ' . $u);
    exit;
}

function eq_error($m) {
    eq_redirect('../equipment.php?error=' . urlencode($m));
}

/* ---------------------------------------------------------------
   Office permission
   The assigned office in staff_offices is the authority for
   Office / Store equipment. Equipment TYPE is not checked.
   --------------------------------------------------------------- */
function nvti_can_access_office($con, $office_id, $staff_id) {
    $s = $con->prepare(
        "SELECT id
         FROM staff_offices
         WHERE staff_id = ?
           AND office_id = ?
           AND status = 'active'
         LIMIT 1"
    );
    if (!$s) {
        return false;
    }

    $s->bind_param('si', $staff_id, $office_id);
    $s->execute();
    $ok = $s->get_result()->num_rows > 0;
    $s->close();

    return $ok;
}

/* ---------------------------------------------------------------
   Get current equipment scope + permission
   --------------------------------------------------------------- */
function nvti_can_access_equipment_action($con, $id, $staff) {
    if (nvti_is_admin($staff)) {
        return true;
    }

    $s = $con->prepare(
        "SELECT lab_id, office_id
         FROM equipment
         WHERE id = ?
         LIMIT 1"
    );
    if (!$s) {
        return false;
    }

    $s->bind_param('i', $id);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $s->close();

    if (!$row) {
        return false;
    }

    if (!empty($row['lab_id'])) {
        return nvti_can_access_lab($con, (int)$row['lab_id']);
    }

    if (!empty($row['office_id'])) {
        return nvti_can_access_office(
            $con,
            (int)$row['office_id'],
            $staff['staff_id']
        );
    }

    return false;
}

if ($action === 'save') {

    $id       = (int)($_POST['id'] ?? 0);
    $scope    = $_POST['scope_type'] ?? 'lab';
    $lab      = (int)($_POST['lab_id'] ?? 0);
    $office   = (int)($_POST['office_id'] ?? 0);
    $type     = (int)($_POST['equipment_type_id'] ?? 0);
    $number   = (int)($_POST['asset_number'] ?? 0);
    $qty      = max(1, (int)($_POST['qty'] ?? 1));

    $desc      = trim($_POST['description_model'] ?? '');
    $ib        = trim($_POST['ib_no'] ?? '');
    $gro_no    = trim($_POST['gro_no'] ?? '');
    $gio_no    = trim($_POST['gio_no'] ?? '');
    $serial    = trim($_POST['serial_no'] ?? '');
    $hdd       = trim($_POST['hdd'] ?? '');
    $ram       = trim($_POST['ram'] ?? '');
    $processor = trim($_POST['processor'] ?? '');
    $location  = trim($_POST['location'] ?? '');
    $purchase  = $_POST['purchase_date'] ?? '';
    $warranty  = $_POST['warranty_expiry'] ?? '';
    $status    = $_POST['status'] ?? 'Active';
    $notes     = trim($_POST['notes'] ?? '');

    if (!in_array($scope, ['lab', 'office'], true)) {
        eq_error('Invalid equipment scope.');
    }

    if ($type < 1 || $desc === '') {
        eq_error('Equipment type and description are required.');
    }

    /* -----------------------------------------------------------
       Resolve scope and verify permission.
       Existing Lab permission system remains unchanged.
       ----------------------------------------------------------- */
    $scopeCode = '';
    $scopeName = '';

    if ($scope === 'lab') {

        if ($lab < 1) {
            eq_error('Please select a laboratory.');
        }

        if (!nvti_is_admin($staff) && !nvti_can_access_lab($con, $lab)) {
            http_response_code(403);
            exit('403 - You do not have permission to use this laboratory.');
        }

        $s = $con->prepare(
            'SELECT lab_code, lab_name
             FROM labs
             WHERE id = ? AND status = "Active"'
        );

        if (!$s) {
            eq_error('Invalid laboratory.');
        }

        $s->bind_param('i', $lab);
        $s->execute();
        $lr = $s->get_result()->fetch_assoc();
        $s->close();

        if (!$lr) {
            eq_error('Invalid or inactive laboratory.');
        }

        $scopeCode = $lr['lab_code'];
        $scopeName = $lr['lab_name'];

    } else {

        if ($office < 1) {
            eq_error('Please select an office / store.');
        }

        if (!nvti_is_admin($staff) &&
            !nvti_can_access_office($con, $office, $staff['staff_id'])) {
            http_response_code(403);
            exit('403 - You do not have permission to manage this office / store.');
        }

        $s = $con->prepare(
            'SELECT office_code, office_name, office_type
             FROM offices
             WHERE id = ? AND status = "Active"'
        );

        if (!$s) {
            eq_error('Invalid office / store.');
        }

        $s->bind_param('i', $office);
        $s->execute();
        $or = $s->get_result()->fetch_assoc();
        $s->close();

        if (!$or) {
            eq_error('Invalid or inactive office / store.');
        }

        $scopeCode = $or['office_code'];
        $scopeName = $or['office_name'];
    }

    /* Equipment type */
    $s = $con->prepare(
        'SELECT type_code
         FROM equipment_types
         WHERE id = ? AND status = "Active"'
    );

    if (!$s) {
        eq_error('Invalid equipment type.');
    }

    $s->bind_param('i', $type);
    $s->execute();
    $tr = $s->get_result()->fetch_assoc();
    $s->close();

    if (!$tr) {
        eq_error('Invalid or inactive equipment type.');
    }

    /* -----------------------------------------------------------
       UPDATE
       ----------------------------------------------------------- */
    if ($id > 0) {

        if (!nvti_can_access_equipment_action($con, $id, $staff)) {
            http_response_code(403);
            exit('403 - You do not have permission to edit this equipment.');
        }

        $s = $con->prepare(
            'SELECT itemno
             FROM equipment
             WHERE id = ?'
        );

        if (!$s) {
            eq_error('Database error while finding equipment.');
        }

        $s->bind_param('i', $id);
        $s->execute();
        $existing = $s->get_result()->fetch_assoc();
        $s->close();

        if (!$existing) {
            eq_error('Equipment not found.');
        }

        $itemno = $existing['itemno'];

        if ($scope === 'lab') {
            $newLab = $lab;
            $newOffice = null;
        } else {
            $newLab = null;
            $newOffice = $office;
        }

        /*
         * UPDATE uses nullable lab_id / office_id.
         * 'ii' is used with null values supported by mysqli.
         */
        $s = $con->prepare(
            'UPDATE equipment SET
                lab_id = ?,
                office_id = ?,
                equipment_type_id = ?,
                description_model = ?,
                ib_no = ?,
                gro_no = ?,
                gio_no = ?,
                serial_no = ?,
                hdd = ?,
                ram = ?,
                processor = ?,
                location = ?,
                qty = ?,
                purchase_date = NULLIF(?, ""),
                warranty_expiry = NULLIF(?, ""),
                status = ?,
                notes = ?
             WHERE id = ?'
        );

        if (!$s) {
            eq_error('Database error while preparing update: ' . $con->error);
        }

        $s->bind_param(
            'iii' . str_repeat('s', 9) . 'i' . 'ssssi',
            $newLab,
            $newOffice,
            $type,
            $desc,
            $ib,
            $gro_no,
            $gio_no,
            $serial,
            $hdd,
            $ram,
            $processor,
            $location,
            $qty,
            $purchase,
            $warranty,
            $status,
            $notes,
            $id
        );

    } else {

        if ($number < 1) {
            eq_error('Enter a valid equipment number.');
        }

        /*
         * One row = one inventory record.
         * Quantity is stored in qty; it does NOT create multiple rows.
         */
        if ($scope === 'lab') {
            $lab_id = $lab;
            $office_id = null;
            $prefix = 'NVTI-BDG-' . $scopeCode . '-' . $tr['type_code'] . '-';

            $check = $con->prepare(
                'SELECT itemno
                 FROM equipment
                 WHERE lab_id = ?
                   AND office_id IS NULL
                   AND equipment_type_id = ?'
            );
            $check->bind_param('ii', $lab, $type);

        } else {
            $lab_id = null;
            $office_id = $office;
            $prefix = 'NVTI-BDG-' . $scopeCode . '-' . $tr['type_code'] . '-';

            $check = $con->prepare(
                'SELECT itemno
                 FROM equipment
                 WHERE office_id = ?
                   AND lab_id IS NULL
                   AND equipment_type_id = ?'
            );
            $check->bind_param('ii', $office, $type);
        }

        if (!$check) {
            eq_error('Database error while checking equipment numbering.');
        }

        $check->execute();
        $result = $check->get_result();

        $maxNo = 0;

        while ($row = $result->fetch_assoc()) {
            if (preg_match('/-(\d+)$/', (string)$row['itemno'], $m)) {
                $existingNo = (int)$m[1];

                if ($existingNo > $maxNo) {
                    $maxNo = $existingNo;
                }
            }
        }

        $check->close();

        $startNumber = $maxNo + 1;

        /* Browser number is advisory; database sequence is authoritative. */
        $itemno = $prefix . str_pad(
            (string)$startNumber,
            2,
            '0',
            STR_PAD_LEFT
        );

        $dup = $con->prepare(
            'SELECT id
             FROM equipment
             WHERE itemno = ?
             LIMIT 1'
        );

        if (!$dup) {
            eq_error('Database error while checking duplicate equipment number.');
        }

        $dup->bind_param('s', $itemno);
        $dup->execute();

        if ($dup->get_result()->num_rows > 0) {
            $dup->close();
            eq_error('Duplicate equipment number: ' . $itemno);
        }

        $dup->close();

        $s = $con->prepare(
            'INSERT INTO equipment
             (
                itemno,
                lab_id,
                office_id,
                equipment_type_id,
                description_model,
                ib_no,
                gro_no,
                gio_no,
                serial_no,
                hdd,
                ram,
                processor,
                location,
                qty,
                purchase_date,
                warranty_expiry,
                status,
                notes
             )
             VALUES
             (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                NULLIF(?, ""),
                NULLIF(?, ""),
                ?, ?
             )'
        );

        if (!$s) {
            eq_error('Database error while preparing save: ' . $con->error);
        }

        $s->bind_param(
            'sii' . str_repeat('s', 9) . 'issssi',
            $itemno,
            $lab_id,
            $office_id,
            $type,
            $desc,
            $ib,
            $gro_no,
            $gio_no,
            $serial,
            $hdd,
            $ram,
            $processor,
            $location,
            $qty,
            $purchase,
            $warranty,
            $status,
            $notes
        );
    }

    if ($s->execute()) {
        eq_redirect(
            '../equipment.php?msg=' .
            urlencode('Equipment saved: ' . $itemno)
        );
    }

    $err = $s->error;
    $s->close();
    eq_error('Save failed: ' . $err);
}

/* ---------------------------------------------------------------
   DELETE
   --------------------------------------------------------------- */
if ($action === 'delete') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id < 1) {
        eq_error('Invalid equipment ID.');
    }

    if (!nvti_can_access_equipment_action($con, $id, $staff)) {
        http_response_code(403);
        exit('403 - You do not have permission to delete this equipment.');
    }

    $s = $con->prepare(
        'DELETE FROM equipment
         WHERE id = ?'
    );

    if (!$s) {
        eq_error('Delete prepare failed: ' . $con->error);
    }

    $s->bind_param('i', $id);

    if ($s->execute()) {
        eq_redirect('../equipment.php?msg=Equipment deleted');
    }

    $err = $s->error;
    $s->close();
    eq_error('Delete failed: ' . $err);
}

eq_redirect('../equipment.php');
?>
