<?php
require '../include/auth.php';

function go($url) {
    header('Location: '.$url);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'assign') {

    $course_no = trim($_POST['course_no'] ?? '');
    $lab_id    = (int)($_POST['lab_id'] ?? 0);
    $staff_id  = trim($_POST['staff_id'] ?? '');

    if ($course_no === '') {
        go('../course_lab_assignment.php?error='.urlencode('Course is required.'));
    }

    $stmt = $con->prepare("
        SELECT course_no
        FROM course
        WHERE course_no = ?
          AND status = 'active'
        LIMIT 1
    ");
    if (!$stmt) die('Database Error: '.h($con->error));
    $stmt->bind_param('s', $course_no);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$course) {
        go('../course_lab_assignment.php?error='.urlencode('Invalid or inactive course.'));
    }

    /*
     * LAB MAPPING
     */
    if ($lab_id > 0) {

        $stmt = $con->prepare("
            SELECT id, lab_code, lab_name, course_no
            FROM labs
            WHERE id = ?
              AND status = 'Active'
            LIMIT 1
        ");
        if (!$stmt) die('Database Error: '.h($con->error));

        $stmt->bind_param('i', $lab_id);
        $stmt->execute();
        $lab = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$lab) {
            go('../course_lab_assignment.php?error='.urlencode('Selected lab is not active.'));
        }

        /*
         * A lab can belong to only one active course.
         */
        if (!empty($lab['course_no']) && $lab['course_no'] !== $course_no) {
            go('../course_lab_assignment.php?error='.urlencode(
                'This lab is already assigned to another course: '.$lab['course_no']
            ));
        }

        /*
         * A course can have one primary lab.
         * Clear its old mapping first.
         */
        $stmt = $con->prepare("
            UPDATE labs
            SET course_no = NULL
            WHERE course_no = ?
              AND id <> ?
        ");
        if (!$stmt) die('Database Error: '.h($con->error));
        $stmt->bind_param('si', $course_no, $lab_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $con->prepare("
            UPDATE labs
            SET course_no = ?
            WHERE id = ?
        ");
        if (!$stmt) die('Database Error: '.h($con->error));
        $stmt->bind_param('si', $course_no, $lab_id);

        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            go('../course_lab_assignment.php?error='.urlencode('Lab update failed: '.$error));
        }
        $stmt->close();
    }

    /*
     * INSTRUCTOR ASSIGNMENT
     */
    if ($staff_id !== '') {

        $stmt = $con->prepare("
            SELECT staff_id
            FROM staff
            WHERE staff_id = ?
              AND status = 'active'
              AND position IN ('Instructor','Senior Instructor')
            LIMIT 1
        ");
        if (!$stmt) die('Database Error: '.h($con->error));

        $stmt->bind_param('s', $staff_id);
        $stmt->execute();
        $staff = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$staff) {
            go('../course_lab_assignment.php?error='.urlencode('Invalid or inactive instructor.'));
        }

        $stmt = $con->prepare("
            SELECT id, status
            FROM instructor_courses
            WHERE staff_id = ?
              AND course_no = ?
            LIMIT 1
        ");
        if (!$stmt) die('Database Error: '.h($con->error));

        $stmt->bind_param('ss', $staff_id, $course_no);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existing) {
            if ($existing['status'] !== 'active') {
                $stmt = $con->prepare("
                    UPDATE instructor_courses
                    SET status = 'active'
                    WHERE id = ?
                ");
                $stmt->bind_param('i', $existing['id']);
                $stmt->execute();
                $stmt->close();
            }
        } else {
            $stmt = $con->prepare("
                INSERT INTO instructor_courses
                    (staff_id, course_no, status)
                VALUES
                    (?, ?, 'active')
            ");
            if (!$stmt) die('Database Error: '.h($con->error));
            $stmt->bind_param('ss', $staff_id, $course_no);
            $stmt->execute();
            $stmt->close();
        }
    }

    /*
     * Keep the physical Instructor -> Lab permission table synchronized.
     * This is especially important for the existing Course & Lab Assignment
     * page, where the course, lab and instructor are selected together.
     *
     * For a selected lab we create/reactivate the exact instructor_labs row.
     * For multi-lab courses, the selected lab is the one the instructor gets.
     */
    if ($staff_id !== '' && $lab_id > 0) {
        $stmt = $con->prepare("
            SELECT id
            FROM instructor_labs
            WHERE staff_id = ?
              AND course_no = ?
              AND lab_id = ?
            LIMIT 1
        ");

        if (!$stmt) {
            go('../course_lab_assignment.php?error='.urlencode('Unable to prepare instructor-lab permission.'));
        }

        $stmt->bind_param('ssi', $staff_id, $course_no, $lab_id);
        $stmt->execute();
        $existingLab = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existingLab) {
            $stmt = $con->prepare("
                UPDATE instructor_labs
                SET status = 'active'
                WHERE id = ?
                LIMIT 1
            ");
            $stmt->bind_param('i', $existingLab['id']);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $con->prepare("
                INSERT INTO instructor_labs
                    (staff_id, course_no, lab_id, status)
                VALUES
                    (?, ?, ?, 'active')
            ");
            $stmt->bind_param('ssi', $staff_id, $course_no, $lab_id);
            $stmt->execute();
            $stmt->close();
        }
    }

    go('../course_lab_assignment.php?msg='.urlencode('Course assignment updated successfully.'));
}

if ($action === 'remove_instructor') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        go('../course_lab_assignment.php?error='.urlencode('Invalid assignment ID.'));
    }

    $stmt = $con->prepare("
        UPDATE instructor_courses
        SET status = 'inactive'
        WHERE id = ?
    ");
    if (!$stmt) die('Database Error: '.h($con->error));

    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        $stmt->close();
        go('../course_lab_assignment.php?msg='.urlencode('Instructor assignment removed.'));
    }

    $error = $stmt->error;
    $stmt->close();

    go('../course_lab_assignment.php?error='.urlencode('Remove failed: '.$error));
}

go('../course_lab_assignment.php?error='.urlencode('Invalid action.'));
