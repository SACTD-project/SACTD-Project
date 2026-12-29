<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once '../../includes/config.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

$download = [
    'id' => '', 'title' => '', 'category' => '', 'file_url' => '',
    'description' => '', 'sort_order' => '0', 'is_active' => '1'
];
$is_edit = false;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("SELECT * FROM downloads WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $download = $result->fetch_assoc() ?: $download;
    $stmt->close();
    $is_edit = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        header("Location: add_download.php?status=error");
        exit();
    }
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $file_url = trim($_POST['file_url'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $id = intval($_POST['id'] ?? 0);

    if ($title === '' || $file_url === '') {
        header("Location: add_download.php" . ($is_edit ? "?id=$id" : "") . "&status=error");
        exit();
    }

    if ($is_edit && $id > 0) {
        $stmt = $con->prepare("UPDATE downloads SET title=?, category=?, file_url=?, description=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->bind_param("sssssii", $title, $category, $file_url, $description, $sort_order, $is_active, $id);
    } else {
        $stmt = $con->prepare("INSERT INTO downloads (title, category, file_url, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $title, $category, $file_url, $description, $sort_order, $is_active);
    }
    if ($stmt->execute()) {
        header("Location: manage_downloads.php?status=" . ($is_edit ? 'updated' : 'created'));
    } else {
        header("Location: manage_downloads.php?status=error");
    }
    $stmt->close();
    exit();
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Downloads</p>
        <h2 class="aw-page-title"><?= $is_edit ? 'Edit' : 'Add' ?> Download</h2>
    </div>
    <a href="manage_downloads.php" class="aw-btn">Back to Downloads</a>
</div>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Download Details</h3>
    </div>
    <div class="aw-card-body">
        <form method="POST" class="aw-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($download['id'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="aw-field">
                <label class="aw-label">Title</label>
                <input type="text" name="title" class="aw-input" value="<?= htmlspecialchars($download['title'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="aw-field">
                <label class="aw-label">Category</label>
                <input type="text" name="category" class="aw-input" value="<?= htmlspecialchars($download['category'], ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g., PDF, Brochure, Form">
            </div>

            <div class="aw-field">
                <label class="aw-label">File URL</label>
                <input type="url" name="file_url" class="aw-input" value="<?= htmlspecialchars($download['file_url'], ENT_QUOTES, 'UTF-8') ?>" required placeholder="https://...">
            </div>

            <div class="aw-field">
                <label class="aw-label">Description</label>
                <textarea name="description" class="aw-input" rows="3"><?= htmlspecialchars($download['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="aw-field">
                <label class="aw-label">Sort Order</label>
                <input type="number" name="sort_order" class="aw-input" value="<?= htmlspecialchars($download['sort_order'], ENT_QUOTES, 'UTF-8') ?>" min="0">
            </div>

            <div class="aw-field">
                <label class="aw-label">Status</label>
                <select name="is_active" class="aw-input">
                    <option value="1" <?= $download['is_active'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $download['is_active'] == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="aw-actions">
                <button type="submit" class="aw-btn aw-btn-primary">Save Download</button>
                <a href="manage_downloads.php" class="aw-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include_once('../include/footer.php'); ?>
