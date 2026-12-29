<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once '../../includes/config.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("DELETE FROM site_pages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_pages.php?status=deleted");
    exit();
}

$status_msg = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'created': $status_msg = 'Page created successfully!'; break;
        case 'updated': $status_msg = 'Page updated successfully!'; break;
        case 'deleted': $status_msg = 'Page deleted successfully.'; break;
        case 'error':   $status_msg = 'An error occurred.'; break;
    }
}

$pages = [];
$result = $con->query("SELECT * FROM site_pages ORDER BY sort_order ASC, id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pages[] = $row;
    }
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Pages</p>
        <h2 class="aw-page-title">Manage Site Pages</h2>
        <p class="aw-page-sub">About, Contact, and other static pages.</p>
    </div>
    <a href="add_page.php" class="aw-btn aw-btn-primary">Add Page</a>
</div>

<?php if ($status_msg): ?>
<div class="aw-alert aw-alert-<?= $status_msg === 'An error occurred.' ? 'danger' : 'success' ?>">
    <?= htmlspecialchars($status_msg, ENT_QUOTES, 'UTF-8') ?>
</div>
<?php endif; ?>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">All Pages</h3>
    </div>
    <div class="aw-card-body">
        <div class="aw-table-wrap">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Slug</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($pages)): ?>
                    <tr><td colspan="5" style="text-align:center;padding:28px;">No pages found.</td></tr>
                <?php else: ?>
                    <?php foreach ($pages as $pg): ?>
                    <tr>
                        <td><?= (int) $pg['id'] ?></td>
                        <td><?= htmlspecialchars($pg['slug'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($pg['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="aw-badge aw-badge-<?= $pg['is_active'] ? 'success' : 'warning' ?>">
                                <?= $pg['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <a href="add_page.php?id=<?= (int) $pg['id'] ?>" class="aw-btn aw-btn-sm">Edit</a>
                            <a href="manage_pages.php?action=delete&id=<?= (int) $pg['id'] ?>" class="aw-btn aw-btn-sm aw-btn-danger" onclick="return confirm('Delete this page?')">Delete</a>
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
