<?php
session_start();
include '../include/connection.php';
include_once '../admin/include/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $login_identifier = trim($_POST['staff_id']); // This can be staff_id, service_id, or username/email
    $password = $_POST['password'];

    if (empty($login_identifier) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields.";
        header("Location: login.php");
        exit();
    }
    
    // --- 1. Staff Check ---
    // Try to log in as a Staff member first
    $query_staff = "SELECT * FROM staff WHERE (staff_id = ? OR service_id = ? OR email = ?) AND status = 'active'";
    $stmt_staff = $con->prepare($query_staff);
    if ($stmt_staff) {
        $stmt_staff->bind_param("sss", $login_identifier, $login_identifier, $login_identifier);
        $stmt_staff->execute();
        $result_staff = $stmt_staff->get_result();

        if ($result_staff && $result_staff->num_rows == 1) {
            $staff = $result_staff->fetch_assoc();

            // Check Password
            if (!empty($staff['password']) && password_verify($password, $staff['password'])) {
                $profilePhoto = $staff['profile_photo'] ?? ($staff['profile_image'] ?? null);

                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Check if this staff member is ALSO an 'admin' type
                if (isset($staff['type']) && $staff['type'] === 'admin') {
                    // --- LOGIN AS ADMIN (from staff table) ---
                    $_SESSION['admin_username'] = $staff['last_name'];
                    $_SESSION['admin_type'] = $staff['type'];
                    $_SESSION['admin_id'] = $staff['staff_id'];
                    $_SESSION['profile_photo'] = $profilePhoto;
                    aw_log_activity($con, 'LOGIN', 'Auth', "Admin signed in via staff account ({$staff['last_name']})");
                    header("Location: ../admin/pages/Dashboard.php");
                    exit();
                } else {
                    // --- LOGIN AS NORMAL STAFF (from staff table) ---
                    $_SESSION['staff_id'] = $staff['staff_id'];
                    $_SESSION['staff_name'] = $staff['first_name'] . ' ' . $staff['last_name'];
                    $_SESSION['position'] = $staff['position'];
                    $_SESSION['course_no'] = $staff['course_no'] ?? null;
                    $_SESSION['profile_photo'] = $profilePhoto;

                    // Determine staff type based on position
                    $staff_type = '';
                    if (in_array($staff['position'], ['Instructor', 'Senior Instructor'])) {
                        $staff_type = 'Academic Staff';
                    } elseif (in_array($staff['position'], ['Non-Academic Staff', 'Management Assistant', 'Program Officer', 'Finance Officer', 'Training Officer', 'Driver'])) {
                        $staff_type = 'Non-Academic Staff';
                    }
                    $_SESSION['staff_type'] = $staff_type;

                    // Redirect based on position - ALL staff go to office folder
                    header("Location: ../office/dashboard.php");
                    exit();
                }
            }
        }
        $stmt_staff->close();
    }

    // --- 2. Admin Table Check (Fallback) ---
    // If login failed as Staff, check the separate 'admin' table
    $query_admin = "SELECT * FROM admin WHERE (username = ? OR email = ?)";
    $stmt_admin = $con->prepare($query_admin);
    if ($stmt_admin) {
        $stmt_admin->bind_param("ss", $login_identifier, $login_identifier);
        $stmt_admin->execute();
        $result_admin = $stmt_admin->get_result();

        if ($result_admin && $result_admin->num_rows == 1) {
            $admin = $result_admin->fetch_assoc();

            // Check Password
            if (!empty($admin['password']) && password_verify($password, $admin['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // --- LOGIN AS ADMIN (from admin table) ---
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_type'] = $admin['type']; // Get type from admin table
                unset($_SESSION['admin_id']); // The admin table has no id column; profile editing falls back to username.
                aw_log_activity($con, 'LOGIN', 'Auth', "Admin signed in ({$admin['username']})");
                header("Location: ../admin/pages/Dashboard.php");
                exit();
            }
        }
        $stmt_admin->close();
    }

    // --- Login Failed ---
    // If both checks fail, show error
    $_SESSION['error'] = "Invalid Login ID, Password, or account is inactive.";
    header("Location: login.php");
    exit();

} else {
    header("Location: login.php");
    exit();
}
?>
