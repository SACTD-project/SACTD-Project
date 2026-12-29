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
    $stmt = $con->prepare("DELETE FROM downloads WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_downloads.php?status=deleted");
    exit();
}

$status_msg = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'created': $status_msg = 'Download created successfully!'; break;
        case 'updated': $status_msg = 'Download updated successfully!'; break;
        case 'deleted': $status_msg = 'Download deleted successfully.'; break;
        case 'error':   $status_msg = 'An error occurred.'; break;
    }
}

$downloads = [];
$result = $con->query("SELECT * FROM downloads ORDER BY sort_order ASC, id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $downloads[] = $row;
    }
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Downloads</p>
        <h2 class="aw-page-title">Manage Downloads</h2>
        <p class="aw-page-sub">Downloadable documents and resources.</p>
    </div>
    <a href="add_download.php" class="aw-btn aw-btn-primary">Add Download</a>
</div>

<?php if ($status_msg): ?>
<div class="aw-alert aw-alert-<?= $status_msg === 'An error occurred.' ? 'danger' : 'success' ?>">
    <?= htmlspecialchars($status_msg, ENT_QUOTES, 'UTF-8') ?>
</div>
<?php endif; ?>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">All Downloads</h3>
    </div>
    <div class="aw-card-body">
        <div class="aw-table-wrap">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>File URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($downloads)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:28px;">No downloads found.</td></tr>
                <?php else: ?>
                    <?php foreach ($downloads as $d): ?>
                    <tr>
                        <td><?= (int) $d['id'] ?></td>
                        <td><?= htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($d['category'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($d['file_url'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="aw-badge aw-badge-<?= $d['is_active'] ? 'success' : 'warning' ?>">
                                <?= $d['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <a href="add_download.php?id=<?= (int) $d['id'] ?>" class="aw-btn aw-btn-sm">Edit</a>
                            <a href="manage_downloads.php?action=delete&id=<?= (int) $d['id'] ?>" class="aw-btn aw-btn-sm aw-btn-danger" onclick="return confirm('Delete this download?')">Delete</a>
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
