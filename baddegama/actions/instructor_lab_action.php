<?php
/*
 * STEP 5 ACTION
 * Instructor -> Course -> Lab assignment
 */

require '../include/auth.php';

$action = $_POST['action'] ?? '';

function backPage($key, $message) {
    header(
        'Location: ../instructor_lab_assignment.php?' .
        http_build_query([$key => $message])
    );
    exit;
}

if ($action === 'assign') {

    $staffId  = trim($_POST['staff_id'] ?? '');
    $courseNo = trim($_POST['course_no'] ?? '');
    $labId    = (int)($_POST['lab_id'] ?? 0);

    if ($staffId === '' || $courseNo === '' || $labId < 1) {
        backPage('error', 'Instructor, Course and Laboratory are required.');
    }

    /*
     * 1. Check instructor exists and is active.
     */
    $stmt = $con->prepare("
        SELECT staff_id, position
        FROM staff
        WHERE staff_id = ?
          AND status = 'active'
          AND position IN ('Instructor', 'Senior Instructor')
        LIMIT 1
    ");

    if (!$stmt) {
        backPage('error', 'Database error while checking instructor.');
    }

    $stmt->bind_param('s', $staffId);
    $stmt->execute();
    $staff = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$staff) {
        backPage('error', 'Selected instructor is not an active Instructor or Senior Instructor.');
    }

    /*
     * 2. Check instructor is already assigned to the course.
     * This keeps Course -> Instructor and Course -> Lab consistent.
     */
    $stmt = $con->prepare("
        SELECT id
        FROM instructor_courses
        WHERE staff_id = ?
          AND course_no = ?
          AND status = 'active'
        LIMIT 1
    ");

    if (!$stmt) {
        backPage('error', 'Database error while checking course assignment.');
    }

    $stmt->bind_param('ss', $staffId, $courseNo);
    $stmt->execute();
    $courseAssignment = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$courseAssignment) {
        backPage(
            'error',
            'This instructor is not assigned to the selected course. Please assign the course to the instructor first.'
        );
    }

    /*
     * 3. Check the lab exists.
     *
     * We do NOT require labs.course_no = selected course.
     * This allows flexible future lab sharing while the
     * course relationship is controlled by this assignment.
     */
    $stmt = $con->prepare("
        SELECT id, lab_name, lab_code
        FROM labs
        WHERE id = ?
          AND status = 'Active'
        LIMIT 1
    ");

    if (!$stmt) {
        backPage('error', 'Database error while checking laboratory.');
    }

    $stmt->bind_param('i', $labId);
    $stmt->execute();
    $lab = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$lab) {
        backPage('error', 'Selected laboratory is invalid or inactive.');
    }

    /*
     * 4. Prevent duplicate assignment.
     */
    $stmt = $con->prepare("
        SELECT id
        FROM instructor_labs
        WHERE staff_id = ?
          AND course_no = ?
          AND lab_id = ?
        LIMIT 1
    ");

    if (!$stmt) {
        backPage('error', 'Database error while checking duplicate assignment.');
    }

    $stmt->bind_param('ssi', $staffId, $courseNo, $labId);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existing) {
        backPage(
            'error',
            'This instructor is already assigned to this course and laboratory.'
        );
    }

    /*
     * 5. Insert.
     */
    $stmt = $con->prepare("
        INSERT INTO instructor_labs
            (staff_id, course_no, lab_id, status)
        VALUES
            (?, ?, ?, 'active')
    ");

    if (!$stmt) {
        backPage('error', 'Unable to prepare instructor-lab assignment.');
    }

    $stmt->bind_param('ssi', $staffId, $courseNo, $labId);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        backPage('error', 'Assignment failed: ' . $error);
    }

    $stmt->close();

    backPage(
        'msg',
        'Instructor successfully assigned to ' . $lab['lab_name'] . '.'
    );
}

if ($action === 'remove') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id < 1) {
        backPage('error', 'Invalid assignment.');
    }

    /*
     * Soft-remove instead of deleting the record.
     * This preserves assignment history.
     */
    $stmt = $con->prepare("
        UPDATE instructor_labs
        SET status = 'inactive'
        WHERE id = ?
        LIMIT 1
    ");

    if (!$stmt) {
        backPage('error', 'Unable to remove assignment.');
    }

    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        backPage('error', 'Remove failed: ' . $error);
    }

    $stmt->close();

    backPage('msg', 'Instructor laboratory assignment removed.');
}

header('Location: ../instructor_lab_assignment.php');
exit;
?>
