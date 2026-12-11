<?php

require '../include/auth.php';

$action = $_POST['action'] ?? '';

if ($action === 'save') {

    $id        = (int)($_POST['id'] ?? 0);
    $lab       = (int)($_POST['lab_id'] ?? 0);
    $type      = (int)($_POST['equipment_type_id'] ?? 0);
    $number    = (int)($_POST['asset_number'] ?? 0);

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


    if ($lab < 1 || $type < 1 || $desc === '') {
        header('Location: ../add_equipment.php?error=' .
            urlencode('Lab, equipment type and description are required'));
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
            'iisssssssssssi',
            $lab,
            $type,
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
       INSERT — AUTOMATIC CONSECUTIVE NUMBERING + QUANTITY
       ============================================================== */

    else {

        $qty = max(1, (int)($_POST['qty'] ?? 1));

        /*
         * The browser displays the next number, but the server is authoritative.
         * Find the highest existing sequence number for this exact Lab + Type.
         */
        $maxNo = 0;

        $check = $con->prepare(
            'SELECT itemno
             FROM equipment
             WHERE lab_id = ? AND equipment_type_id = ?'
        );

        if (!$check) {
            header(
                'Location: ../add_equipment.php?error=' .
                urlencode('Database error: ' . $con->error)
            );
            exit;
        }

        $check->bind_param('ii', $lab, $type);
        $check->execute();
        $result = $check->get_result();

        while ($row = $result->fetch_assoc()) {
            if (preg_match('/-(\d+)$/', (string)$row['itemno'], $m)) {
                $existingNo = (int)$m[1];

                if ($existingNo > $maxNo) {
                    $maxNo = $existingNo;
                }
            }
        }

        $check->close();

        /*
         * Example:
         * Existing 01, 02
         * Quantity 3
         * => 03, 04, 05
         * Next => 06
         */
        /*
         * The database is authoritative.
         * Ignore the browser's displayed asset_number for sequencing.
         * Always start at MAX(existing suffix) + 1.
         */
        $startNumber = $maxNo + 1;

        $con->begin_transaction();

        try {

            $insert = $con->prepare(
                'INSERT INTO equipment
                (
                    itemno,
                    lab_id,
                    equipment_type_id,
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
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                    NULLIF(?, ""),
                    NULLIF(?, ""),
                    ?,
                    ?
                )'
            );

            if (!$insert) {
                throw new Exception($con->error);
            }

            $created = [];

            for ($i = 0; $i < $qty; $i++) {

                $currentNumber = $startNumber + $i;

                $itemno =
                    'NVTI-BDG-' .
                    $lr['lab_code'] .
                    '-' .
                    $tr['type_code'] .
                    '-' .
                    str_pad(
                        (string)$currentNumber,
                        2,
                        '0',
                        STR_PAD_LEFT
                    );

                /* Final duplicate protection. */
                $dup = $con->prepare(
                    'SELECT id FROM equipment WHERE itemno = ? LIMIT 1'
                );

                if (!$dup) {
                    throw new Exception($con->error);
                }

                $dup->bind_param('s', $itemno);
                $dup->execute();

                if ($dup->get_result()->num_rows > 0) {
                    $dup->close();
                    throw new Exception(
                        'Duplicate equipment number: ' . $itemno
                    );
                }

                $dup->close();

                $insert->bind_param(
                    'siisssssssssss',
                    $itemno,
                    $lab,
                    $type,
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

                if (!$insert->execute()) {
                    throw new Exception($insert->error);
                }

                $created[] = $itemno;
            }

            $insert->close();
            $con->commit();

            header(
                'Location: ../manage_equipment.php?msg=' .
                urlencode(
                    $qty > 1
                    ? 'Equipment saved: ' . implode(', ', $created)
                    : 'Equipment saved: ' . $created[0]
                )
            );
            exit;

        } catch (Exception $e) {

            if ($con->errno === 0) {
                // no-op; transaction rollback below is safe
            }

            $con->rollback();

            if (isset($insert) && $insert) {
                $insert->close();
            }

            header(
                'Location: ../add_equipment.php?error=' .
                urlencode('Save failed: ' . $e->getMessage())
            );
            exit;
        }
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
