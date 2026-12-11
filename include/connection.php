<?php
// Configure DB_HOST, DB_USER, DB_PASSWORD and DB_NAME in the PHP runtime.
// Local development defaults match the bundled NVTI database dump.
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME') ?: 'nvtibadde_vta_baddegama';

if ($password === false) {
    $password = '';
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = @new mysqli($servername, $username, $password, $dbname);

if ($con->connect_errno) {
    error_log('NVTI database connection failed (code ' . $con->connect_errno . ').');
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again shortly.');
}

if (!$con->set_charset('utf8mb4')) {
    error_log('NVTI database charset setup failed (code ' . $con->errno . ').');
    $con->close();
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again shortly.');
}
?>
