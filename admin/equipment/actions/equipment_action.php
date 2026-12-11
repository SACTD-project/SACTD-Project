<?php

require '../include/auth.php';

$action = $_POST['action'] ?? '';

if ($action === 'save') {

    $id        = (int)($_POST['id'] ?? 0);
    $lab       = (int)($_POST['lab_id'] ?? 0);
    $type      = (int)($_POST['equipment_type_id'] ?? 0);
    $number    = (int)($_POST['asset_number'] ?? 1);
    $qty       = (int)($_POST['qty'] ?? 1);

    $desc      = trim($_POST['description_model'] ?? '');
    $ib        = trim($_POST['ib_no'] ?? '');
    $serial    = trim($_POST['serial_no'] ?? '');
    $hdd       = trim($_POST['hdd'] ?? '');
    $ram       = trim($_POST['ram'] ?? '');
    $processor = trim($_POST['processor'] ?? '');
    $location  = trim($_POST['location'] ?? '');
    $purchase  = $_POST['purchase_date'] ?? '';
    $warranty  = $_POST['warranty_expiry'] ?? '';
    $status    = $_POST['status'] ?? 'Active';
    $notes     = trim($_POST['notes'] ?? '');


    if ($lab < 1 || $type < 1 || $desc === '' || $qty < 1) {
        header('Location: ../add_equipment.php?error=' .
            urlencode('Lab, equipment type, description and quantity are required'));
        exit;
    }


    /* Get Lab Code */
    $s = $con->prepare(
        'SELECT lab_code FROM labs WHERE id = ? AND status = "Active"'
    );

    if (!$s) {
        die('Database error: ' . htmlspecialchars($con->error));
    }

    $s->bind_param('i', $lab);
    $s->execute();

    $lr = $s->get_result()->fetch_assoc();

    $s->close();


    /* Get Equipment Type Code */
    $s = $con->prepare(
        'SELECT type_code FROM equipment_types
         WHERE id = ? AND status = "Active"'
    );

    if (!$s) {
        die('Database error: ' . htmlspecialchars($con->error));
    }

    $s->bind_param('i', $type);
    $s->execute();

    $tr = $s->get_result()->fetch_assoc();

    $s->close();


    if (!$lr || !$tr) {
        header('Location: ../add_equipment.php?error=' .
            urlencode('Invalid or inactive lab / equipment type'));
        exit;
    }


    $itemno = '';


    /* ==============================================================
       UPDATE
       ============================================================== */

    if ($id > 0) {

        $s = $con->prepare(
            'SELECT itemno FROM equipment WHERE id = ?'
        );

        if (!$s) {
            die('Database error: ' . htmlspecialchars($con->error));
        }

        $s->bind_param('i', $id);
        $s->execute();

        $existing = $s->get_result()->fetch_assoc();

        $itemno = $existing['itemno'] ?? '';

        $s->close();


        $s = $con->prepare(
            'UPDATE equipment SET
                lab_id = ?,
                equipment_type_id = ?,
                qty = ?,
                description_model = ?,
                ib_no = ?,
                serial_no = ?,
                hdd = ?,
                ram = ?,
                processor = ?,
                location = ?,
                purchase_date = NULLIF(?, ""),
                warranty_expiry = NULLIF(?, ""),
                status = ?,
                notes = ?
             WHERE id = ?'
        );

        if (!$s) {
            die('Database error: ' . htmlspecialchars($con->error));
        }

        $s->bind_param(
            'iiisssssssssssi',
            $lab,
            $type,
            $qty,
            $desc,
            $ib,
            $serial,
            $hdd,
            $ram,
            $processor,
            $location,
            $purchase,
            $warranty,
            $status,
            $notes,
            $id
        );

    }


    /* ==============================================================
       INSERT
       ============================================================== */

    else {

        if ($number < 1) {
            header('Location: ../add_equipment.php?error=' .
                urlencode('Enter a valid equipment number'));
            exit;
        }


        $itemno =
            'NVTI-BDG-' .
            $lr['lab_code'] .
            '-' .
            $tr['type_code'] .
            '-' .
            str_pad(
                (string)$number,
                2,
                '0',
                STR_PAD_LEFT
            );


        /* Prevent duplicate asset number */
        $check = $con->prepare(
            'SELECT id FROM equipment WHERE itemno = ?'
        );

        if (!$check) {
            die('Database error: ' . htmlspecialchars($con->error));
        }

        $check->bind_param('s', $itemno);
        $check->execute();

        $duplicate = $check->get_result()->fetch_assoc();

        $check->close();


        if ($duplicate) {

            header(
                'Location: ../add_equipment.php?error=' .
                urlencode(
                    'Equipment ID already exists: ' . $itemno
                )
            );

            exit;
        }


        $s = $con->prepare(
            'INSERT INTO equipment
            (
                itemno,
                lab_id,
                equipment_type_id,
                qty,
                description_model,
                ib_no,
                serial_no,
                hdd,
                ram,
                processor,
                location,
                purchase_date,
                warranty_expiry,
                status,
                notes
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                NULLIF(?, ""),
                NULLIF(?, ""),
                ?,
                ?
            )'
        );


        if (!$s) {
            die(
                'INSERT Prepare Error: ' .
                htmlspecialchars($con->error)
            );
        }


        $s->bind_param(
            'siiisssssssssss',
            $itemno,
            $lab,
            $type,
            $qty,
            $desc,
            $ib,
            $serial,
            $hdd,
            $ram,
            $processor,
            $location,
            $purchase,
            $warranty,
            $status,
            $notes
        );

    }


    /* ==============================================================
       EXECUTE
       ============================================================== */

    if ($s->execute()) {

        header(
            'Location: ../manage_equipment.php?msg=' .
            urlencode('Equipment saved: ' . $itemno)
        );

    } else {

        header(
            'Location: ../add_equipment.php?error=' .
            urlencode(
                'Save failed: ' . $s->error
            )
        );

    }

    exit;
}


/* ================================================================
   DELETE
   ================================================================ */

if ($action === 'delete') {

    $id = (int)($_POST['id'] ?? 0);

    $s = $con->prepare(
        'DELETE FROM equipment WHERE id = ?'
    );

    if (!$s) {
        die(
            'Delete Prepare Error: ' .
            htmlspecialchars($con->error)
        );
    }

    $s->bind_param('i', $id);


    if ($s->execute()) {

        header(
            'Location: ../manage_equipment.php?msg=' .
            urlencode('Equipment deleted')
        );

    } else {

        header(
            'Location: ../manage_equipment.php?error=' .
            urlencode('Delete failed: ' . $s->error)
        );

    }

    exit;
}


header('Location: ../manage_equipment.php');
exit;