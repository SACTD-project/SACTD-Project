<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../include/auth.php';


/*
|--------------------------------------------------------------------------
| SAVE MAINTENANCE
|--------------------------------------------------------------------------
*/

if (isset($_POST['action']) && $_POST['action'] === 'save') {

    $equipment_id = isset($_POST['equipment_id'])
        ? (int) $_POST['equipment_id']
        : 0;

    $maintenance_date = !empty($_POST['maintenance_date'])
        ? $_POST['maintenance_date']
        : date('Y-m-d');

    $issue_observation = trim(
        $_POST['issue_observation'] ?? ''
    );

    $action_taken = trim(
        $_POST['action_taken'] ?? ''
    );

    $parts_software = trim(
        $_POST['parts_software'] ?? ''
    );

    $technician = trim(
        $_POST['technician'] ?? ''
    );

    $status = $_POST['status'] ?? 'Completed';

    $remarks = trim(
        $_POST['remarks'] ?? ''
    );


    /*
    |--------------------------------------------------------------------------
    | Validate Equipment
    |--------------------------------------------------------------------------
    */

    if ($equipment_id <= 0) {

        die("
            <h2>Invalid Equipment</h2>
            Equipment ID is missing.
        ");

    }


    /*
    |--------------------------------------------------------------------------
    | Check Equipment Exists
    |--------------------------------------------------------------------------
    */

    $check = $con->prepare(
        "SELECT id FROM equipment WHERE id = ?"
    );

    if (!$check) {

        die("
            <h2>Database Error</h2>
            " . htmlspecialchars($con->error) . "
        ");

    }

    $check->bind_param(
        "i",
        $equipment_id
    );

    $check->execute();

    $check_result = $check->get_result();

    if ($check_result->num_rows == 0) {

        die("
            <h2>Equipment Not Found</h2>
            Equipment ID: " . $equipment_id . "
        ");

    }

    $check->close();


    /*
    |--------------------------------------------------------------------------
    | Insert Maintenance Record
    |--------------------------------------------------------------------------
    */

    $sql = "
        INSERT INTO equipment_maintenance
        (
            equipment_id,
            maintenance_date,
            issue_observation,
            action_taken,
            parts_software,
            technician,
            status,
            remarks
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = $con->prepare($sql);


    /*
    |--------------------------------------------------------------------------
    | Check Prepare
    |--------------------------------------------------------------------------
    */

    if (!$stmt) {

        die("
            <h2>SQL Prepare Error</h2>

            <p>
            " . htmlspecialchars($con->error) . "
            </p>

            <p>
            Please check whether the
            <b>equipment_maintenance</b>
            table exists.
            </p>
        ");

    }


    /*
    |--------------------------------------------------------------------------
    | Bind Parameters
    |--------------------------------------------------------------------------
    */

    $stmt->bind_param(
        "isssssss",
        $equipment_id,
        $maintenance_date,
        $issue_observation,
        $action_taken,
        $parts_software,
        $technician,
        $status,
        $remarks
    );


    /*
    |--------------------------------------------------------------------------
    | Execute
    |--------------------------------------------------------------------------
    */

    if (!$stmt->execute()) {

        die("
            <h2>SQL Execute Error</h2>

            <p>
            " . htmlspecialchars($stmt->error) . "
            </p>
        ");

    }


    /*
    |--------------------------------------------------------------------------
    | Success
    |--------------------------------------------------------------------------
    */

    $stmt->close();

    header(
        "Location: ../maintenance.php?equipment_id="
        . $equipment_id
        . "&msg=Maintenance record added"
    );

    exit;
}



/*
|--------------------------------------------------------------------------
| DELETE MAINTENANCE
|--------------------------------------------------------------------------
*/

if (
    isset($_POST['action'])
    &&
    $_POST['action'] === 'delete'
) {

    $id = isset($_POST['id'])
        ? (int) $_POST['id']
        : 0;

    $equipment_id = isset($_POST['equipment_id'])
        ? (int) $_POST['equipment_id']
        : 0;


    if ($id <= 0) {

        die("Invalid maintenance record.");

    }


    $stmt = $con->prepare(
        "DELETE FROM equipment_maintenance
         WHERE id = ?"
    );


    if (!$stmt) {

        die(
            "Database Error: "
            . htmlspecialchars($con->error)
        );

    }


    $stmt->bind_param(
        "i",
        $id
    );


    if (!$stmt->execute()) {

        die(
            "Delete Error: "
            . htmlspecialchars($stmt->error)
        );

    }


    $stmt->close();


    header(
        "Location: ../maintenance.php?equipment_id="
        . $equipment_id
        . "&msg=Maintenance record deleted"
    );

    exit;
}

// new
$return_itemno = trim($_POST['return_itemno'] ?? '');

if ($return_itemno !== '') {

    header(
        'Location: /equipment/?itemno=' .
        urlencode($return_itemno)
    );

} else {

    header(
        'Location: ../maintenance.php?equipment_id=' .
        (int)$equipment_id
    );
}

exit;


header(
    "Location: ../maintenance.php"
);

exit;