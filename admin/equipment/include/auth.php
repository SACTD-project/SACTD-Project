<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_username'])) {
    header('Location: ../../../log/login.php?error=Please_Login');
    exit;
}
require_once __DIR__ . '/../../../include/connection.php';
if (!isset($con) || !($con instanceof mysqli)) { die('Database connection unavailable.'); }
$con->set_charset('utf8mb4');
