<?php
session_start();
include_once('../include/header.php');
include_once('../../include/connection.php');

// Access check
if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

$project = [
    'id' => '', 'title' => '', 'excerpt' => '', 'categories' => '',
    'image' => '', 'link' => '', 'sort_order' => '0', 'is_active' => '1'
];
$is_edit = false;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc() ?: $project;
    $stmt->close();
    $is_edit = true;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        header("Location: add_project.php?status=error");
        exit();
    }
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $categories = trim($_POST['categories'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $id = intval($_POST['id'] ?? 0);

    if ($title === '') {
        header("Location: add_project.php" . ($is_edit ? "?id=$id" : "") . "&status=error");
        exit();
    }

    if ($is_edit && $id > 0) {
        $stmt = $con->prepare("UPDATE projects SET title=?, excerpt=?, categories=?, image=?, link=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->bind_param("ssssssii", $title, $excerpt, $categories, $image, $link, $sort_order, $is_active, $id);
    } else {
        $stmt = $con->prepare("INSERT INTO projects (title, excerpt, categories, image, link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $title, $excerpt, $categories, $image, $link, $sort_order, $is_active);
    }
    if ($stmt->execute()) {
        header("Location: manage_projects.php?status=" . ($is_edit ? 'updated' : 'created'));
    } else {
        header("Location: manage_projects.php?status=error");
    }
    $stmt->close();
    exit();
}
?>
<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Projects</p>
        <h2 class="aw-page-title"><?= $is_edit ? 'Edit' : 'Add' ?> Project</h2>
    </div>
    <a href="manage_projects.php" class="aw-btn">Back to Projects</a>
</div>

<div class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Project Details</h3>
    </div>
    <div class="aw-card-body">
        <form method="POST" class="aw-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="aw-field">
                <label class="aw-label">Title</label>
                <input type="text" name="title" class="aw-input" value="<?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="aw-field">
                <label class="aw-label">Excerpt / Description</label>
                <textarea name="excerpt" class="aw-input" rows="3"><?= htmlspecialchars($project['excerpt'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="aw-field">
                <label class="aw-label">Categories</label>
                <input type="text" name="categories" class="aw-input" value="<?= htmlspecialchars($project['categories'], ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g., Conferences, Events, Marketing">
            </div>

            <div class="aw-field">
                <label class="aw-label">Image Path</label>
                <input type="text" name="image" class="aw-input" value="<?= htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g., assets/img/event-1.jpg">
            </div>

            <div class="aw-field">
                <label class="aw-label">Link URL</label>
                <input type="url" name="link" class="aw-input" value="<?= htmlspecialchars($project['link'], ENT_QUOTES, 'UTF-8') ?>" placeholder="https://sactd.edu.lk/project/...">
            </div>

            <div class="aw-field">
                <label class="aw-label">Sort Order</label>
                <input type="number" name="sort_order" class="aw-input" value="<?= htmlspecialchars($project['sort_order'], ENT_QUOTES, 'UTF-8') ?>" min="0">
            </div>

            <div class="aw-field">
                <label class="aw-label">Status</label>
                <select name="is_active" class="aw-input">
                    <option value="1" <?= $project['is_active'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $project['is_active'] == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="aw-actions">
                <button type="submit" class="aw-btn aw-btn-primary">Save Project</button>
                <a href="manage_projects.php" class="aw-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include_once('../include/footer.php'); ?>
