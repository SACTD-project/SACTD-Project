<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once '../../includes/config.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

// Mark as read
if (isset($_GET['action']) && $_GET['action'] === 'read' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("UPDATE contact_inquiries SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_inquiries.php");
    exit();
}

// Delete inquiry
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("DELETE FROM contact_inquiries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_inquiries.php");
    exit();
}

$inquiries = get_contact_inquiries();
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Inbox · Contact</p>
        <h2 class="aw-page-title">Contact Inquiries</h2>
        <p class="aw-page-sub">Messages from the public contact form.</p>
    </div>
</div>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">All Inquiries</h3>
    </div>
    <div class="aw-card-body">
        <div class="aw-table-wrap">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($inquiries)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:28px;">No inquiries found.</td></tr>
                <?php else: ?>
                    <?php foreach ($inquiries as $inq): ?>
                    <tr>
                        <td><?= (int) $inq['id'] ?></td>
                        <td><?= htmlspecialchars($inq['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($inq['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($inq['subject'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(mb_substr($inq['message'], 0, 80), ENT_QUOTES, 'UTF-8') ?><?= mb_strlen($inq['message']) > 80 ? '&hellip;' : '' ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($inq['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="aw-badge aw-badge-<?= $inq['is_read'] ? 'success' : 'warning' ?>">
                                <?= $inq['is_read'] ? 'Read' : 'Unread' ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!$inq['is_read']): ?>
                            <a href="manage_inquiries.php?action=read&id=<?= (int) $inq['id'] ?>" class="aw-btn aw-btn-sm">Mark Read</a>
                            <?php endif; ?>
                            <a href="manage_inquiries.php?action=delete&id=<?= (int) $inq['id'] ?>" class="aw-btn aw-btn-sm aw-btn-danger" onclick="return confirm('Delete this inquiry?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include_once('../include/footer.php'); ?>
