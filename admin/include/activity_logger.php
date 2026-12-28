<?php
/**
 * SACTD Admin Activity Logger (Audit Trail)
 * Equivalent to WP Activity Log — records admin logins and CRUD actions.
 */

if (!function_exists('aw_log_activity')) {
    function aw_log_activity(mysqli $con, string $action, string $objectType, string $description): void
    {
        if ($con->connect_errno) {
            return;
        }
        $actor = $_SESSION['admin_username'] ?? ($_SESSION['staff_name'] ?? 'System');
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        $stmt = @$con->prepare(
            "INSERT INTO activity_log (actor, action, object_type, description, ip_address) VALUES (?, ?, ?, ?, ?)"
        );
        if ($stmt) {
            $stmt->bind_param('sssss', $actor, $action, $objectType, $description, $ip);
            @$stmt->execute();
            $stmt->close();
        }
    }
}
