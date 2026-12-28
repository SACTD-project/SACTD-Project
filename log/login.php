<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['staff_id'])) {
    header("Location: ../office/dashboard.php");
    exit();
}
if (isset($_SESSION['admin_username'])) {
    header("Location: ../admin/pages/Dashboard.php");
    exit();
}

$flash_error = '';
if (isset($_SESSION['error'])) {
    $flash_error = (string) $_SESSION['error'];
    unset($_SESSION['error']);
} elseif (isset($_GET['error']) && $_GET['error'] === 'Please_Login') {
    $flash_error = 'Please sign in to access the workspace.';
}

$flash_success = '';
if (isset($_SESSION['success'])) {
    $flash_success = (string) $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | SACTD Admin Workspace</title>
    <link rel="icon" href="../assets/img/logo.png" type="image/png">
    <script src="../admin/js/Theme.js"></script>
    <link rel="stylesheet" href="../admin/css/workspace.css">
</head>
<body>
    <div class="aw-login-shell">
        <!-- Left Panel: Dark Carbon Editorial Brand -->
        <aside class="aw-login-left">
            <div class="aw-login-brand">
                <img src="../assets/img/logo.png" alt="SACTD Logo">
                <div>
                    <div class="aw-login-brand-name">SACTD</div>
                    <div class="aw-login-brand-sub">UNESCO Category 2 Centre</div>
                </div>
            </div>

            <div class="aw-login-editorial">
                <p class="aw-login-eyebrow">Archival Workspace</p>
                <h1 class="aw-login-headline">South Asian Centre for Teacher Development</h1>
                <p class="aw-login-desc">
                    Central administration for programmes, faculty records, student enrollments,
                    regional events, and public site publishing across South Asia.
                </p>
            </div>

            <div class="aw-login-meta">
                <span>SACTD ADMIN · V2.0</span>
                <span>MEEPE, SRI LANKA</span>
            </div>
        </aside>

        <!-- Right Panel: Warm Paper / Deep Carbon Canvas -->
        <main class="aw-login-right">
            <div class="aw-login-topbar">
                <a href="../index.php" class="aw-login-back">&larr; View Public Site</a>
                <button type="button" class="aw-btn aw-btn-sm" data-admin-theme-toggle aria-pressed="false" aria-label="Toggle color theme">
                    <svg class="aw-theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"></path>
                    </svg>
                    <svg class="aw-theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"></path>
                    </svg>
                    <span data-theme-label>Dark</span>
                </button>
            </div>

            <div class="aw-login-center">
                <div class="aw-login-box">
                    <h2 class="aw-login-heading">Sign in to workspace</h2>
                    <p class="aw-login-subtitle">Enter your administrator or staff credentials to continue.</p>

                    <?php if ($flash_error !== ''): ?>
                        <div class="aw-alert aw-alert-danger" role="alert">
                            <?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($flash_success !== ''): ?>
                        <div class="aw-alert aw-alert-success" role="status">
                            <?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="login_process.php" method="POST" class="aw-login-form" autocomplete="on">
                        <div class="aw-field">
                            <label for="staff_id" class="aw-label">Username / Staff ID / Email</label>
                            <input
                                type="text"
                                id="staff_id"
                                name="staff_id"
                                class="aw-input"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="e.g. Admin or staff@sactd.edu.lk"
                            >
                        </div>

                        <div class="aw-field">
                            <label for="password" class="aw-label">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="aw-input"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                            >
                        </div>

                        <button type="submit" class="aw-btn aw-btn-primary aw-btn-block">
                            Sign In
                        </button>
                    </form>

                    <div class="aw-login-hint">
                        <p class="aw-login-hint-title">Access Notice</p>
                        Authorized SACTD administrators and staff may sign in using their assigned
                        username, service ID, or institutional email address.
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
