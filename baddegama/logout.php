<?php

/*
|--------------------------------------------------------------------------
| NVTI Baddegama Equipment Management
| Secure Logout
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    session_name('BDG_EQUIPMENT_SESSION');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/baddegama',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| Clear all session variables
|--------------------------------------------------------------------------
*/

$_SESSION = [];

/*
|--------------------------------------------------------------------------
| Delete Equipment Management session cookie
|--------------------------------------------------------------------------
*/

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

/*
|--------------------------------------------------------------------------
| Destroy session
|--------------------------------------------------------------------------
*/

session_destroy();

/*
|--------------------------------------------------------------------------
| Redirect to login
|--------------------------------------------------------------------------
*/

header('Location: /baddegama/login.php?logout=1');
exit;