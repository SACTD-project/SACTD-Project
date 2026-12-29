<?php
/**
 * Handles the feedback dialog submission and redirects back to the referring page.
 */
session_start();
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $name     = clean($_POST['name'] ?? '', 120);
    $role     = clean($_POST['role'] ?? '', 120);
    $rating   = (int) ($_POST['rating'] ?? 0);
    $feedback = clean($_POST['feedback'] ?? '', 1500);

    if ($name !== '' && $feedback !== '' && $rating >= 1 && $rating <= 5) {
        save_submission('feedback', compact('name', 'role', 'rating', 'feedback'));
    }
}

$target = $_SERVER['HTTP_REFERER'] ?? url('pages/stories.php');
// Only redirect back to our own host.
$host = parse_url($target, PHP_URL_HOST);
if ($host !== null && $host !== ($_SERVER['HTTP_HOST'] ?? '')) {
    $target = url('pages/stories.php');
}
$sep = str_contains($target, '?') ? '&' : '?';
header('Location: ' . $target . $sep . 'feedback=ok#feedback');
exit;
