<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once '../../includes/config.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

$page = [
    'id' => '', 'slug' => '', 'title' => '', 'content' => '',
    'meta_description' => '', 'sort_order' => '0', 'is_active' => '1'
];
$is_edit = false;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("SELECT * FROM site_pages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $page = $result->fetch_assoc() ?: $page;
    $stmt->close();
    $is_edit = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        header("Location: add_page.php?status=error");
        exit();
    }
    $slug = trim($_POST['slug'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $id = intval($_POST['id'] ?? 0);

    if ($slug === '' || $title === '') {
        header("Location: add_page.php" . ($is_edit ? "?id=$id" : "") . "&status=error");
        exit();
    }

    if ($is_edit && $id > 0) {
        $stmt = $con->prepare("UPDATE site_pages SET slug=?, title=?, content=?, meta_description=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->bind_param("sssssii", $slug, $title, $content, $meta_description, $sort_order, $is_active, $id);
    } else {
        $stmt = $con->prepare("INSERT INTO site_pages (slug, title, content, meta_description, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $slug, $title, $content, $meta_description, $sort_order, $is_active);
    }
    if ($stmt->execute()) {
        header("Location: manage_pages.php?status=" . ($is_edit ? 'updated' : 'created'));
    } else {
        header("Location: manage_pages.php?status=error");
    }
    $stmt->close();
    exit();
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Pages</p>
        <h2 class="aw-page-title"><?= $is_edit ? 'Edit' : 'Add' ?> Page</h2>
    </div>
    <a href="manage_pages.php" class="aw-btn">Back to Pages</a>
</div>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Page Details</h3>
    </div>
    <div class="aw-card-body">
        <form method="POST" class="aw-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($page['id'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="aw-field">
                <label class="aw-label">Slug</label>
                <input type="text" name="slug" class="aw-input" value="<?= htmlspecialchars($page['slug'], ENT_QUOTES, 'UTF-8') ?>" required placeholder="e.g., about, contact">
            </div>

            <div class="aw-field">
                <label class="aw-label">Title</label>
                <input type="text" name="title" class="aw-input" value="<?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="aw-field">
                <label class="aw-label">Content</label>
                <textarea name="content" class="aw-input" rows="6"><?= htmlspecialchars($page['content'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="aw-field">
                <label class="aw-label">Meta Description</label>
                <input type="text" name="meta_description" class="aw-input" value="<?= htmlspecialchars($page['meta_description'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="aw-field">
                <label class="aw-label">Sort Order</label>
                <input type="number" name="sort_order" class="aw-input" value="<?= htmlspecialchars($page['sort_order'], ENT_QUOTES, 'UTF-8') ?>" min="0">
            </div>

            <div class="aw-field">
                <label class="aw-label">Status</label>
                <select name="is_active" class="aw-input">
                    <option value="1" <?= $page['is_active'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $page['is_active'] == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="aw-actions">
                <button type="submit" class="aw-btn aw-btn-primary">Save Page</button>
                <a href="manage_pages.php" class="aw-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include_once('../include/footer.php'); ?>
