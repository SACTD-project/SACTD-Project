<?php
$PAGE_TITLE = 'Homepage Content';
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once('../include/activity_logger.php');

$message = '';
$message_type = '';
$active_tab = $_GET['tab'] ?? 'slides';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($con) && !$con->connect_errno) {
    $action = $_POST['action'] ?? '';
    $active_tab = $_POST['tab'] ?? $active_tab;

    if ($action === 'add_slide') {
        $tag = trim($_POST['tag'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $text = trim($_POST['text'] ?? '');
        $image = trim($_POST['image'] ?? 'img/hero-1.jpg');
        $sort = (int) ($_POST['sort_order'] ?? 1);
        if ($title !== '') {
            $stmt = $con->prepare("INSERT INTO hero_slides (tag, title, text, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            if ($stmt) {
                $stmt->bind_param('ssssi', $tag, $title, $text, $image, $sort);
                if ($stmt->execute()) {
                    $message = 'Hero slide added.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Hero Slide', "Added slide: $title");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_slide') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM hero_slides WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Hero slide deleted.';
            $message_type = 'success';
            aw_log_activity($con, 'DELETE', 'Hero Slide', "Deleted slide #$id");
        }
    } elseif ($action === 'add_department') {
        $slug = strtolower(preg_replace('/[^a-z0-9\-]/', '', trim($_POST['slug'] ?? '')));
        $name = trim($_POST['name'] ?? '');
        $blurb = trim($_POST['blurb'] ?? '');
        $icon = trim($_POST['icon'] ?? 'book');
        $sort = (int) ($_POST['sort_order'] ?? 1);
        if ($slug !== '' && $name !== '') {
            $stmt = $con->prepare("INSERT INTO departments (slug, name, blurb, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE name = VALUES(name), blurb = VALUES(blurb), icon = VALUES(icon), sort_order = VALUES(sort_order)");
            if ($stmt) {
                $stmt->bind_param('ssssi', $slug, $name, $blurb, $icon, $sort);
                if ($stmt->execute()) {
                    $message = 'Department saved.';
                    $message_type = 'success';
                    aw_log_activity($con, 'UPDATE', 'Department', "Saved department: $name ($slug)");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_department') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM departments WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Department deleted.';
            $message_type = 'success';
            aw_log_activity($con, 'DELETE', 'Department', "Deleted department #$id");
        }
    } elseif ($action === 'add_stat') {
        $value = trim($_POST['value'] ?? '');
        $label = trim($_POST['label'] ?? '');
        $sort = (int) ($_POST['sort_order'] ?? 1);
        if ($value !== '' && $label !== '') {
            $stmt = $con->prepare("INSERT INTO site_stats (value, label, sort_order, is_active) VALUES (?, ?, ?, 1)");
            if ($stmt) {
                $stmt->bind_param('ssi', $value, $label, $sort);
                if ($stmt->execute()) {
                    $message = 'Headline stat added.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Site Stat', "Added stat: $value ($label)");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_stat') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM site_stats WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Stat deleted.';
            $message_type = 'success';
        }
    } elseif ($action === 'add_country') {
        $name = trim($_POST['name'] ?? '');
        $sort = (int) ($_POST['sort_order'] ?? 1);
        if ($name !== '') {
            $stmt = $con->prepare("INSERT INTO site_countries (name, sort_order, is_active) VALUES (?, ?, 1)");
            if ($stmt) {
                $stmt->bind_param('si', $name, $sort);
                if ($stmt->execute()) {
                    $message = 'Member country added.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Country', "Added country: $name");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_country') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM site_countries WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Member country deleted.';
            $message_type = 'success';
        }
    } elseif ($action === 'add_download') {
        $title = trim($_POST['title'] ?? '');
        $file_url = trim($_POST['file_url'] ?? '');
        $type = trim($_POST['type'] ?? 'PDF');
        $sort = (int) ($_POST['sort_order'] ?? 1);
        if ($title !== '' && $file_url !== '') {
            $stmt = $con->prepare("INSERT INTO site_downloads (title, file_url, type, sort_order, is_active) VALUES (?, ?, ?, ?, 1)");
            if ($stmt) {
                $stmt->bind_param('sssi', $title, $file_url, $type, $sort);
                if ($stmt->execute()) {
                    $message = 'Download resource added.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Download', "Added download: $title");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_download') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM site_downloads WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Download deleted.';
            $message_type = 'success';
        }
    }
}

$slides = $departments = $stats = $countries = $downloads = [];
if (isset($con) && !$con->connect_errno) {
    if ($r = @$con->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id ASC")) while ($row = $r->fetch_assoc()) $slides[] = $row;
    if ($r = @$con->query("SELECT * FROM departments ORDER BY sort_order ASC, id ASC")) while ($row = $r->fetch_assoc()) $departments[] = $row;
    if ($r = @$con->query("SELECT * FROM site_stats ORDER BY sort_order ASC, id ASC")) while ($row = $r->fetch_assoc()) $stats[] = $row;
    if ($r = @$con->query("SELECT * FROM site_countries ORDER BY sort_order ASC, id ASC")) while ($row = $r->fetch_assoc()) $countries[] = $row;
    if ($r = @$con->query("SELECT * FROM site_downloads ORDER BY sort_order ASC, id ASC")) while ($row = $r->fetch_assoc()) $downloads[] = $row;
}
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Public Website</p>
        <h2 class="aw-page-title">Homepage &amp; Blocks</h2>
        <p class="aw-page-sub">Manage hero carousel slides, training departments, headline numbers, member countries, and downloads.</p>
    </div>
    <a href="../../index.php" target="_blank" rel="noopener" class="aw-btn">Preview Homepage</a>
</div>

<?php if ($message !== ''): ?>
    <div class="aw-alert aw-alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="aw-card">
    <div class="aw-card-body">
        <div class="aw-tabs" role="tablist">
            <button type="button" class="aw-tab <?= $active_tab === 'slides' ? 'is-active' : '' ?>" data-tab-target="tab-slides">Hero Slides (<?= count($slides) ?>)</button>
            <button type="button" class="aw-tab <?= $active_tab === 'departments' ? 'is-active' : '' ?>" data-tab-target="tab-departments">Departments (<?= count($departments) ?>)</button>
            <button type="button" class="aw-tab <?= $active_tab === 'stats' ? 'is-active' : '' ?>" data-tab-target="tab-stats">Headline Stats (<?= count($stats) ?>)</button>
            <button type="button" class="aw-tab <?= $active_tab === 'countries' ? 'is-active' : '' ?>" data-tab-target="tab-countries">Countries (<?= count($countries) ?>)</button>
            <button type="button" class="aw-tab <?= $active_tab === 'downloads' ? 'is-active' : '' ?>" data-tab-target="tab-downloads">Downloads (<?= count($downloads) ?>)</button>
        </div>

        <!-- TAB 1: HERO SLIDES -->
        <div id="tab-slides" class="aw-tab-panel <?= $active_tab === 'slides' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_homepage.php?tab=slides" style="margin-bottom:20px;">
                <input type="hidden" name="action" value="add_slide">
                <input type="hidden" name="tab" value="slides">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Eyebrow Tag</label>
                        <input name="tag" type="text" class="aw-input" placeholder="e.g. UNESCO Category 2 Centre" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Slide Title</label>
                        <input name="title" type="text" class="aw-input" placeholder="Main headline" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Image Path</label>
                        <input name="image" type="text" class="aw-input aw-mono" value="img/hero-1.jpg" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Sort Order</label>
                        <input name="sort_order" type="number" class="aw-input aw-mono" value="<?= count($slides) + 1 ?>">
                    </div>
                    <div class="aw-field aw-field-full">
                        <label class="aw-label">Description Text</label>
                        <textarea name="text" rows="2" class="aw-textarea" required></textarea>
                    </div>
                </div>
                <div class="aw-form-actions">
                    <button type="submit" class="aw-btn aw-btn-primary">Add Slide</button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead><tr><th>Order</th><th>Tag</th><th>Title</th><th>Image</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($slides as $s): ?>
                            <tr>
                                <td class="aw-cell-mono">#<?= (int) $s['sort_order'] ?></td>
                                <td><span class="aw-badge"><?= htmlspecialchars($s['tag'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="aw-cell-primary"><?= htmlspecialchars($s['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="aw-cell-mono"><?= htmlspecialchars($s['image'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form method="POST" action="manage_homepage.php?tab=slides" onsubmit="return confirm('Delete this slide?');">
                                        <input type="hidden" name="action" value="delete_slide">
                                        <input type="hidden" name="tab" value="slides">
                                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: DEPARTMENTS -->
        <div id="tab-departments" class="aw-tab-panel <?= $active_tab === 'departments' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_homepage.php?tab=departments" style="margin-bottom:20px;">
                <input type="hidden" name="action" value="add_department">
                <input type="hidden" name="tab" value="departments">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Slug (Unique ID)</label>
                        <input name="slug" type="text" class="aw-input aw-mono" placeholder="e.g. inclusive" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Department Name</label>
                        <input name="name" type="text" class="aw-input" placeholder="e.g. Inclusive Education" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Sort Order</label>
                        <input name="sort_order" type="number" class="aw-input aw-mono" value="<?= count($departments) + 1 ?>">
                    </div>
                    <div class="aw-field aw-field-full">
                        <label class="aw-label">Short Description</label>
                        <textarea name="blurb" rows="2" class="aw-textarea" required></textarea>
                    </div>
                </div>
                <div class="aw-form-actions">
                    <button type="submit" class="aw-btn aw-btn-primary">Save Department</button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead><tr><th>Order</th><th>Slug</th><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($departments as $d): ?>
                            <tr>
                                <td class="aw-cell-mono">#<?= (int) $d['sort_order'] ?></td>
                                <td class="aw-cell-mono"><?= htmlspecialchars($d['slug'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="aw-cell-primary"><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($d['blurb'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form method="POST" action="manage_homepage.php?tab=departments" onsubmit="return confirm('Delete this department?');">
                                        <input type="hidden" name="action" value="delete_department">
                                        <input type="hidden" name="tab" value="departments">
                                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: HEADLINE STATS -->
        <div id="tab-stats" class="aw-tab-panel <?= $active_tab === 'stats' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_homepage.php?tab=stats" style="margin-bottom:20px;">
                <input type="hidden" name="action" value="add_stat">
                <input type="hidden" name="tab" value="stats">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Stat Value</label>
                        <input name="value" type="text" class="aw-input" placeholder="e.g. 12.9M+" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Stat Label</label>
                        <input name="label" type="text" class="aw-input" placeholder="e.g. Teachers in SAARC region" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Sort Order</label>
                        <input name="sort_order" type="number" class="aw-input aw-mono" value="<?= count($stats) + 1 ?>">
                    </div>
                </div>
                <div class="aw-form-actions">
                    <button type="submit" class="aw-btn aw-btn-primary">Add Stat</button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead><tr><th>Order</th><th>Value</th><th>Label</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($stats as $st): ?>
                            <tr>
                                <td class="aw-cell-mono">#<?= (int) $st['sort_order'] ?></td>
                                <td class="aw-cell-primary aw-mono"><?= htmlspecialchars($st['value'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($st['label'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form method="POST" action="manage_homepage.php?tab=stats" onsubmit="return confirm('Delete this stat?');">
                                        <input type="hidden" name="action" value="delete_stat">
                                        <input type="hidden" name="tab" value="stats">
                                        <input type="hidden" name="id" value="<?= (int) $st['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: MEMBER COUNTRIES -->
        <div id="tab-countries" class="aw-tab-panel <?= $active_tab === 'countries' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_homepage.php?tab=countries" style="margin-bottom:20px;">
                <input type="hidden" name="action" value="add_country">
                <input type="hidden" name="tab" value="countries">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Country Name</label>
                        <input name="name" type="text" class="aw-input" placeholder="e.g. Sri Lanka" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Sort Order</label>
                        <input name="sort_order" type="number" class="aw-input aw-mono" value="<?= count($countries) + 1 ?>">
                    </div>
                </div>
                <div class="aw-form-actions">
                    <button type="submit" class="aw-btn aw-btn-primary">Add Country</button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead><tr><th>Order</th><th>Country</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($countries as $c): ?>
                            <tr>
                                <td class="aw-cell-mono">#<?= (int) $c['sort_order'] ?></td>
                                <td class="aw-cell-primary"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form method="POST" action="manage_homepage.php?tab=countries" onsubmit="return confirm('Remove this country?');">
                                        <input type="hidden" name="action" value="delete_country">
                                        <input type="hidden" name="tab" value="countries">
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 5: DOWNLOADS -->
        <div id="tab-downloads" class="aw-tab-panel <?= $active_tab === 'downloads' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_homepage.php?tab=downloads" style="margin-bottom:20px;">
                <input type="hidden" name="action" value="add_download">
                <input type="hidden" name="tab" value="downloads">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Document Title</label>
                        <input name="title" type="text" class="aw-input" placeholder="e.g. SACTD Prospectus 2026" required>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">File Type</label>
                        <input name="type" type="text" class="aw-input aw-mono" value="PDF">
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Sort Order</label>
                        <input name="sort_order" type="number" class="aw-input aw-mono" value="<?= count($downloads) + 1 ?>">
                    </div>
                    <div class="aw-field aw-field-full">
                        <label class="aw-label">File URL</label>
                        <input name="file_url" type="url" class="aw-input" placeholder="https://..." required>
                    </div>
                </div>
                <div class="aw-form-actions">
                    <button type="submit" class="aw-btn aw-btn-primary">Add Download</button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead><tr><th>Order</th><th>Title</th><th>Type</th><th>URL</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($downloads as $dl): ?>
                            <tr>
                                <td class="aw-cell-mono">#<?= (int) $dl['sort_order'] ?></td>
                                <td class="aw-cell-primary"><?= htmlspecialchars($dl['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="aw-badge"><?= htmlspecialchars($dl['type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="aw-cell-mono"><a href="<?= htmlspecialchars($dl['file_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Open Link &rarr;</a></td>
                                <td>
                                    <form method="POST" action="manage_homepage.php?tab=downloads" onsubmit="return confirm('Delete this download?');">
                                        <input type="hidden" name="action" value="delete_download">
                                        <input type="hidden" name="tab" value="downloads">
                                        <input type="hidden" name="id" value="<?= (int) $dl['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('[data-tab-target]');
    var panels = document.querySelectorAll('.aw-tab-panel');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var id = tab.getAttribute('data-tab-target');
            tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
            panels.forEach(function (p) { p.classList.toggle('is-active', p.id === id); });
        });
    });
});
</script>

<?php
if (isset($con)) $con->close();
include_once('../include/footer.php');
?>
