<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Access Check ---
if (!isset($_SESSION['admin_username'])) {
    session_destroy();
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

$admin_username = (string) $_SESSION['admin_username'];
$admin_display_name = $admin_username;
$admin_display_type = isset($_SESSION['admin_type']) ? ucfirst((string) $_SESSION['admin_type']) : 'Administrator';
$admin_photo = $_SESSION['profile_photo'] ?? '';

// Live sidebar counts (safe defaults)
$nav_counts = [
    'students'     => 0,
    'staff'        => 0,
    'courses'      => 0,
    'events'       => 0,
    'testimonials' => 0,
    'jobs'         => 0,
    'feedback'     => 0,
    'users'        => 0,
];

include_once __DIR__ . '/../../include/connection.php';
include_once __DIR__ . '/../../includes/config.php';
if (isset($con) && !$con->connect_errno) {
    // Look up full staff name/photo if this admin is in staff table
    $stmt_admin = $con->prepare("SELECT first_name, last_name, profile_photo, type FROM staff WHERE last_name = ? LIMIT 1");
    if ($stmt_admin) {
        $stmt_admin->bind_param("s", $admin_username);
        $stmt_admin->execute();
        $res_admin = $stmt_admin->get_result();
        if ($res_admin && $res_admin->num_rows === 1) {
            $admin_data = $res_admin->fetch_assoc();
            $admin_display_name = trim(($admin_data['first_name'] ?? '') . ' ' . ($admin_data['last_name'] ?? '')) ?: $admin_username;
            if (!empty($admin_data['type'])) {
                $admin_display_type = ucfirst((string) $admin_data['type']);
            }
            if (!empty($admin_data['profile_photo'])) {
                $admin_photo = $admin_data['profile_photo'];
            }
        }
        $stmt_admin->close();
    }

    $count_queries = [
        'students'     => "SELECT COUNT(*) AS c FROM student_enrollments",
        'staff'        => "SELECT COUNT(*) AS c FROM staff",
        'courses'      => "SELECT COUNT(*) AS c FROM course",
        'events'       => "SELECT COUNT(*) AS c FROM events",
        'testimonials' => "SELECT COUNT(*) AS c FROM testimonials",
        'jobs'         => "SELECT COUNT(*) AS c FROM job_openings WHERE status = 'open'",
        'feedback'     => "SELECT COUNT(*) AS c FROM feedback",
        'users'        => "SELECT COUNT(*) AS c FROM admin",
        'projects'     => "SELECT COUNT(*) AS c FROM projects",
        'downloads'    => "SELECT COUNT(*) AS c FROM downloads",
        'inquiries'    => "SELECT COUNT(*) AS c FROM contact_inquiries",
    ];
    foreach ($count_queries as $key => $sql) {
        $r = @$con->query($sql);
        if ($r && ($row = $r->fetch_assoc())) {
            $nav_counts[$key] = (int) $row['c'];
        }
    }
}

$current_page = basename($_SERVER['PHP_SELF'] ?? '');

$page_titles = [
    'Dashboard.php'              => 'Dashboard',
    'student_register.php'       => 'Add Student',
    'manage_students.php'        => 'Manage Students',
    'view_student_details.php'   => 'Student Details',
    'staff_register.php'         => 'Add Staff',
    'manage_staff.php'           => 'Manage Staff',
    'view_staff_details.php'     => 'Staff Details',
    'add_course.php'             => 'Add Course',
    'manage_course.php'          => 'Manage Courses',
    'manage_modules.php'         => 'Manage Modules',
    'event_admin.php'            => 'Events Management',
    'manage images.php'          => 'Manage Images',
    'manage_success_stories.php' => 'Success Stories',
    'edit_success_story.php'     => 'Edit Success Story',
    'season_settings.php'        => 'Season & Popup',
    'site_settings.php'          => 'Site Settings',
    'mail_management.php'        => 'Mail Management',
    'manage_feedback.php'        => 'Manage Feedback',
    'manage_testimonials.php'    => 'Testimonials',
    'manage_projects.php'        => 'Manage Projects',
    'manage_downloads.php'       => 'Manage Downloads',
    'manage_inquiries.php'       => 'Contact Inquiries',
    'manage_homepage.php'        => 'Homepage & Blocks',
    'manage_jobs.php'            => 'Job Openings',
    'form_submissions.php'       => 'Form Submissions',
    'manage_users.php'           => 'Users & Roles',
    'activity_log.php'           => 'Activity Log',
    'profile_update.php'         => 'Profile Settings',
    'reset_password.php'         => 'Reset Password',
];
$workspace_title = $PAGE_TITLE ?? ($page_titles[$current_page] ?? 'Admin Workspace');

if (!function_exists('aw_nav_active')) {
    function aw_nav_active(string $target, string $current): string
    {
        return strcasecmp($target, $current) === 0 ? ' is-active' : '';
    }
}

$admin_initial = strtoupper(substr(trim($admin_display_name) ?: 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($workspace_title, ENT_QUOTES, 'UTF-8') ?> | SACTD Admin</title>
    <link rel="icon" href="../../assets/img/logo.png" type="image/png">
    <script src="../js/Theme.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            corePlugins: { preflight: false }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="../css/workspace.css">
</head>
<body>
<div class="aw-shell">
    <!-- Mobile Sidebar Backdrop -->
    <div id="aw-backdrop" class="aw-backdrop" aria-hidden="true"></div>

    <!-- Fixed 246px Dark Carbon Sidebar -->
    <aside id="aw-sidebar" class="aw-sidebar" aria-label="Workspace navigation">
        <div class="aw-sidebar-brand">
            <a href="Dashboard.php" class="aw-brand-link">
                <img src="../../assets/img/logo.png" alt="SACTD" class="aw-brand-mark">
                <span class="aw-brand-text">
                    <span class="aw-brand-title">SACTD Admin</span>
                    <span class="aw-brand-sub">Archival Workspace</span>
                </span>
            </a>
            <button type="button" id="aw-menu-close" class="aw-sidebar-close" aria-label="Close navigation">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="aw-sidebar-nav">
            <p class="aw-nav-section">Workspace</p>
            <a href="Dashboard.php" class="aw-nav-link<?= aw_nav_active('Dashboard.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span class="aw-nav-label">Dashboard</span>
            </a>

            <p class="aw-nav-section">Students</p>
            <a href="student_register.php" class="aw-nav-link<?= aw_nav_active('student_register.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                <span class="aw-nav-label">Add Student</span>
            </a>
            <a href="manage_students.php" class="aw-nav-link<?= aw_nav_active('manage_students.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span class="aw-nav-label">Manage Students</span>
                <span class="aw-nav-count"><?= $nav_counts['students'] ?></span>
            </a>

            <p class="aw-nav-section">Staff</p>
            <a href="staff_register.php" class="aw-nav-link<?= aw_nav_active('staff_register.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span class="aw-nav-label">Add Staff</span>
            </a>
            <a href="manage_staff.php" class="aw-nav-link<?= aw_nav_active('manage_staff.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="1"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span class="aw-nav-label">Manage Staff</span>
                <span class="aw-nav-count"><?= $nav_counts['staff'] ?></span>
            </a>

            <p class="aw-nav-section">Programmes</p>
            <a href="add_course.php" class="aw-nav-link<?= aw_nav_active('add_course.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span class="aw-nav-label">Add Course</span>
            </a>
            <a href="manage_course.php" class="aw-nav-link<?= aw_nav_active('manage_course.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span class="aw-nav-label">Manage Courses</span>
                <span class="aw-nav-count"><?= $nav_counts['courses'] ?></span>
            </a>
            <a href="manage_modules.php" class="aw-nav-link<?= aw_nav_active('manage_modules.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                <span class="aw-nav-label">Manage Modules</span>
            </a>

            <p class="aw-nav-section">Content &amp; Events</p>
            <a href="manage_homepage.php" class="aw-nav-link<?= aw_nav_active('manage_homepage.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="1"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                <span class="aw-nav-label">Homepage &amp; Blocks</span>
            </a>
            <a href="event_admin.php" class="aw-nav-link<?= aw_nav_active('event_admin.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="1"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span class="aw-nav-label">Projects &amp; Events</span>
                <span class="aw-nav-count"><?= $nav_counts['events'] ?></span>
            </a>
            <a href="manage_testimonials.php" class="aw-nav-link<?= aw_nav_active('manage_testimonials.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
                <span class="aw-nav-label">Testimonials</span>
                <span class="aw-nav-count"><?= $nav_counts['testimonials'] ?></span>
            </a>
            <a href="manage_projects.php" class="aw-nav-link<?= aw_nav_active('manage_projects.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="16" y1="6" x2="8" y2="6"/><line x1="16" y1="12" x2="8" y2="12"/><line x1="16" y1="18" x2="8" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                <span class="aw-nav-label">Projects</span>
                <span class="aw-nav-count"><?= $nav_counts['projects'] ?? 0 ?></span>
            </a>
            <a href="manage_downloads.php" class="aw-nav-link<?= aw_nav_active('manage_downloads.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span class="aw-nav-label">Downloads</span>
                <span class="aw-nav-count"><?= $nav_counts['downloads'] ?? 0 ?></span>
            </a>
            <a href="manage images.php" class="aw-nav-link<?= aw_nav_active('manage images.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="1"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span class="aw-nav-label">Media Gallery</span>
            </a>
            <a href="manage_success_stories.php" class="aw-nav-link<?= aw_nav_active('manage_success_stories.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span class="aw-nav-label">Success Stories</span>
            </a>

            <p class="aw-nav-section">Careers &amp; Inbox</p>
            <a href="manage_jobs.php" class="aw-nav-link<?= aw_nav_active('manage_jobs.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="1"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                <span class="aw-nav-label">Job Openings</span>
                <span class="aw-nav-count"><?= $nav_counts['jobs'] ?></span>
            </a>
            <a href="form_submissions.php" class="aw-nav-link<?= aw_nav_active('form_submissions.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                <span class="aw-nav-label">Form Submissions</span>
            </a>
            <a href="manage_feedback.php" class="aw-nav-link<?= aw_nav_active('manage_feedback.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span class="aw-nav-label">Feedback</span>
                <span class="aw-nav-count"><?= $nav_counts['feedback'] ?></span>
            </a>
            <a href="manage_inquiries.php" class="aw-nav-link<?= aw_nav_active('manage_inquiries.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12c0-4.971-3.699-9-9-9s-9 4.029-9 9c0 3.248 1.787 6.068 4.461 7.696a9.013 9.013 0 0 1-12.424 0A8.97 8.97 0 0 1 3 12c0-4.971 3.699-9 9-9s9 4.029 9 9"/></svg>
                <span class="aw-nav-label">Contact Inquiries</span>
                <span class="aw-nav-count"><?= $nav_counts['inquiries'] ?? 0 ?></span>
            </a>

            <p class="aw-nav-section">System &amp; Settings</p>
            <a href="site_settings.php" class="aw-nav-link<?= aw_nav_active('site_settings.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span class="aw-nav-label">Site Settings</span>
            </a>
            <a href="season_settings.php" class="aw-nav-link<?= aw_nav_active('season_settings.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
                <span class="aw-nav-label">Season &amp; Popup</span>
            </a>
            <a href="mail_management.php" class="aw-nav-link<?= aw_nav_active('mail_management.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span class="aw-nav-label">Mail Settings</span>
            </a>
            <a href="manage_users.php" class="aw-nav-link<?= aw_nav_active('manage_users.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span class="aw-nav-label">Users &amp; Roles</span>
                <span class="aw-nav-count"><?= $nav_counts['users'] ?></span>
            </a>
            <a href="activity_log.php" class="aw-nav-link<?= aw_nav_active('activity_log.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                <span class="aw-nav-label">Activity Log</span>
            </a>
            <a href="profile_update.php" class="aw-nav-link<?= aw_nav_active('profile_update.php', $current_page) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c2.7 0 4.5-2 4.5-4.5S14.7 3 12 3 7.5 5 7.5 7.5 9.3 12 12 12z"/><path d="M4 21v-1c0-3.3 3.6-6 8-6s8 2.7 8 6v1"/></svg>
                <span class="aw-nav-label">Profile</span>
            </a>
        </nav>

        <div class="aw-sidebar-footer">
            <div class="aw-user-block">
                <div class="aw-user-avatar">
                    <?php if (!empty($admin_photo)): ?>
                        <img src="../../uploads/profile_photos/<?= htmlspecialchars($admin_photo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($admin_display_name, ENT_QUOTES, 'UTF-8') ?>">
                    <?php else: ?>
                        <?= htmlspecialchars($admin_initial, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </div>
                <div class="aw-user-meta">
                    <div class="aw-user-name"><?= htmlspecialchars($admin_display_name, ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="aw-user-role"><?= htmlspecialchars($admin_display_type, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <div class="aw-sidebar-footer-links">
                <a href="../../index.php" target="_blank" rel="noopener" class="aw-sidebar-foot-btn">View Site</a>
                <a href="../lib/logout.php" class="aw-sidebar-foot-btn is-danger">Sign Out</a>
            </div>
        </div>
    </aside>

    <!-- Fluid Main Workspace Column -->
    <div class="aw-main-col">
        <!-- Slim 1px Bottom-Bordered Topbar -->
        <header class="aw-topbar">
            <div class="aw-topbar-left">
                <button type="button" id="aw-menu-open" class="aw-menu-btn" aria-controls="aw-sidebar" aria-expanded="false" aria-label="Open navigation">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <span class="aw-topbar-crumb">SACTD /</span>
                <h1 class="aw-topbar-title"><?= htmlspecialchars($workspace_title, ENT_QUOTES, 'UTF-8') ?></h1>
            </div>

            <div class="aw-topbar-actions">
                <button type="button" class="aw-btn aw-btn-sm" data-admin-theme-toggle aria-pressed="false" aria-label="Toggle color theme">
                    <svg class="aw-theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"></path>
                    </svg>
                    <svg class="aw-theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"></path>
                    </svg>
                    <span class="aw-hide-mobile" data-theme-label>Dark</span>
                </button>
                <a href="../../index.php" target="_blank" rel="noopener" class="aw-btn aw-btn-sm aw-hide-mobile">
                    View Site
                </a>
                <a href="../lib/logout.php" class="aw-btn aw-btn-sm aw-btn-danger">
                    Sign Out
                </a>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="aw-content" id="main-content">
