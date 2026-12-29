<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');

// Access check
if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

// Handle actions
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_projects.php?status=deleted");
    exit();
}

$status_msg = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'created': $status_msg = 'Project created successfully!'; break;
        case 'updated': $status_msg = 'Project updated successfully!'; break;
        case 'deleted': $status_msg = 'Project deleted successfully.'; break;
        case 'error':   $status_msg = 'An error occurred.'; break;
    }
}

// Fetch all projects
$projects = [];
$result = $con->query("SELECT * FROM projects ORDER BY sort_order ASC, id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Projects</p>
        <h2 class="aw-page-title">Manage Projects</h2>
        <p class="aw-page-sub">Homepage project cards and featured initiatives.</p>
    </div>
    <a href="add_project.php" class="aw-btn aw-btn-primary">Add Project</a>
</div>

<?php if ($status_msg): ?>
<div class="aw-alert aw-alert-<?= $status_msg === 'An error occurred.' ? 'danger' : 'success' ?>">
    <?= htmlspecialchars($status_msg, ENT_QUOTES, 'UTF-8') ?>
</div>
<?php endif; ?>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">All Projects</h3>
    </div>
    <div class="aw-card-body">
        <div class="aw-table-wrap">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Categories</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($projects)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:28px;">No projects found.</td></tr>
                <?php else: ?>
                    <?php foreach ($projects as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['categories'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p['image'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="aw-badge aw-badge-<?= $p['is_active'] ? 'success' : 'warning' ?>">
                                <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <a href="add_project.php?id=<?= (int) $p['id'] ?>" class="aw-btn aw-btn-sm">Edit</a>
                            <a href="manage_projects.php?action=delete&id=<?= (int) $p['id'] ?>" class="aw-btn aw-btn-sm aw-btn-danger" onclick="return confirm('Delete this project?')">Delete</a>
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
