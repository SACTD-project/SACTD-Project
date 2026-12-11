<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama Equipment Management
| Root Entry Point
|--------------------------------------------------------------------------
| Logged in     -> Dashboard
| Not logged in -> Login
|--------------------------------------------------------------------------
*/

/*
 * Start the SAME session used by include/auth.php.
 * We only need to check whether a valid Equipment Management
 * login session already exists.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_name('BDG_EQUIPMENT_SESSION');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/baddegama',
        'secure'   => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/*
 * Valid login session:
 *   Admin      -> dashboard.php
 *   Instructor -> dashboard.php
 */
if (
    !empty($_SESSION['bdg_user_id']) &&
    !empty($_SESSION['bdg_role']) &&
    in_array($_SESSION['bdg_role'], ['admin', 'instructor'], true)
) {
    header('Location: /baddegama/dashboard.php');
    exit;
}

/*
 * No valid login:
 * Go directly to login.php WITHOUT adding
 * ?error=Please+login.
 */
header('Location: /baddegama/login.php');
exit;