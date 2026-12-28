<?php
$PAGE_TITLE = 'Activity Log';
include_once('../include/header.php');
include_once('../../include/connection.php');

$filterAction = trim($_GET['action_filter'] ?? '');
$logs = [];

if (isset($con) && !$con->connect_errno) {
    if ($filterAction !== '') {
        $stmt = @$con->prepare("SELECT * FROM activity_log WHERE action = ? ORDER BY created_at DESC, id DESC LIMIT 100");
        if ($stmt) {
            $stmt->bind_param('s', $filterAction);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res) while ($r = $res->fetch_assoc()) $logs[] = $r;
            $stmt->close();
        }
    } else {
        $res = @$con->query("SELECT * FROM activity_log ORDER BY created_at DESC, id DESC LIMIT 100");
        if ($res) while ($r = $res->fetch_assoc()) $logs[] = $r;
    }
}
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Security · Audit Trail</p>
        <h2 class="aw-page-title">Activity Log</h2>
        <p class="aw-page-sub">Chronological audit trail of admin logins, content updates, and configuration changes.</p>
    </div>
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <?php foreach (['' => 'All', 'LOGIN' => 'Logins', 'CREATE' => 'Created', 'UPDATE' => 'Updated', 'DELETE' => 'Deleted'] as $k => $lbl): ?>
            <a href="activity_log.php<?= $k !== '' ? '?action_filter=' . urlencode($k) : '' ?>"
               class="aw-btn aw-btn-sm <?= $filterAction === $k ? 'aw-btn-primary' : '' ?>">
                <?= $lbl ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Audit Events</h3>
        <span class="aw-card-meta">Latest <?= count($logs) ?> Records</span>
    </div>
    <div class="aw-table-wrap">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Object</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                        $badge = match ($log['action']) {
                            'CREATE', 'LOGIN' => 'aw-badge-success',
                            'UPDATE'          => 'aw-badge-warning',
                            'DELETE'          => 'aw-badge-danger',
                            default           => '',
                        };
                        ?>
                        <tr>
                            <td class="aw-cell-mono"><?= htmlspecialchars($log['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-primary"><?= htmlspecialchars($log['actor'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="aw-badge <?= $badge ?>"><?= htmlspecialchars($log['action'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="aw-cell-mono"><?= htmlspecialchars($log['object_type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($log['description'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= htmlspecialchars($log['ip_address'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">
                            No activity logged yet. Admin changes and sign-ins will appear here automatically.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
if (isset($con)) $con->close();
include_once('../include/footer.php');
?>
