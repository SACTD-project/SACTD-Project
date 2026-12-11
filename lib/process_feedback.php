<?php
include_once '../include/connection.php';

$redirect_page = '../pages/index.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header("Location: $redirect_page");
    exit();
}

$user_name = trim((string)($_POST['name'] ?? ''));
$feedback = trim((string)($_POST['feedback'] ?? ''));
$rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);

if ($user_name === '' || $feedback === '' || $rating === false || $rating === null || $rating < 1 || $rating > 5) {
    header("Location: $redirect_page?status=validation_failed");
    exit();
}

$stmt = $con->prepare('INSERT INTO feedback (user_name, feedback, rating, approve) VALUES (?, ?, ?, 0)');
if (!$stmt) {
    error_log('Feedback insert prepare failed (code ' . $con->errno . ').');
    $con->close();
    header("Location: $redirect_page?status=dberror");
    exit();
}

$stmt->bind_param('ssi', $user_name, $feedback, $rating);
$status = $stmt->execute() ? 'success' : 'error';
if ($status === 'error') {
    error_log('Feedback insert execute failed (code ' . $stmt->errno . ').');
}

$stmt->close();
$con->close();
header("Location: $redirect_page?status=$status");
exit();
?>
