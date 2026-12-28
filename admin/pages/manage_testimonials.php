<?php
$PAGE_TITLE = 'Testimonials';
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once('../include/activity_logger.php');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($con) && !$con->connect_errno) {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id         = (int) ($_POST['id'] ?? 0);
        $name       = trim($_POST['name'] ?? '');
        $meta       = trim($_POST['meta'] ?? '');
        $quote      = trim($_POST['quote'] ?? '');
        $stars      = max(1, min(5, (int) ($_POST['stars'] ?? 5)));
        $sort_order = max(0, (int) ($_POST['sort_order'] ?? 0));
        $is_active  = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $quote === '') {
            $message = 'Author/Programme name and quote are required.';
            $message_type = 'danger';
        } elseif ($id > 0) {
            $stmt = $con->prepare("UPDATE testimonials SET quote = ?, name = ?, meta = ?, stars = ?, is_active = ?, sort_order = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('sssiiii', $quote, $name, $meta, $stars, $is_active, $sort_order, $id);
                if ($stmt->execute()) {
                    $message = 'Testimonial updated.';
                    $message_type = 'success';
                    aw_log_activity($con, 'UPDATE', 'Testimonial', "Updated testimonial #$id ($name)");
                } else {
                    $message = 'Failed to update: ' . $stmt->error;
                    $message_type = 'danger';
                }
                $stmt->close();
            }
        } else {
            $stmt = $con->prepare("INSERT INTO testimonials (quote, name, meta, stars, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param('sssiii', $quote, $name, $meta, $stars, $is_active, $sort_order);
                if ($stmt->execute()) {
                    $message = 'Testimonial added.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Testimonial', "Added testimonial ($name)");
                } else {
                    $message = 'Failed to add: ' . $stmt->error;
                    $message_type = 'danger';
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'toggle') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("UPDATE testimonials SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                $message = 'Testimonial visibility updated.';
                $message_type = 'success';
                aw_log_activity($con, 'UPDATE', 'Testimonial', "Toggled visibility for testimonial #$id");
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM testimonials WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                $message = 'Testimonial deleted.';
                $message_type = 'success';
                aw_log_activity($con, 'DELETE', 'Testimonial', "Deleted testimonial #$id");
            }
        }
    }
}

$editing = null;
if (isset($_GET['edit']) && isset($con) && !$con->connect_errno) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $con->prepare("SELECT * FROM testimonials WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $edit_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $editing = $res->fetch_assoc();
        }
        $stmt->close();
    }
}

$rows = [];
if (isset($con) && !$con->connect_errno) {
    $res = @$con->query("SELECT * FROM testimonials ORDER BY sort_order ASC, id DESC");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
}
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Content · Voices</p>
        <h2 class="aw-page-title">Testimonials</h2>
        <p class="aw-page-sub">Manage participant quotes and workshop testimonials displayed on the public site.</p>
    </div>
    <?php if ($editing): ?>
        <a href="manage_testimonials.php" class="aw-btn">Cancel Edit</a>
    <?php endif; ?>
</div>

<?php if ($message !== ''): ?>
    <div class="aw-alert aw-alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="aw-card" style="margin-bottom:20px;">
    <div class="aw-card-head">
        <h3 class="aw-card-title"><?= $editing ? 'Edit Testimonial #' . (int) $editing['id'] : 'Add Testimonial' ?></h3>
        <span class="aw-card-meta"><?= $editing ? 'Editing' : 'New Entry' ?></span>
    </div>
    <div class="aw-card-body">
        <form method="POST" action="manage_testimonials.php">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

            <div class="aw-form-grid">
                <div class="aw-field">
                    <label for="t_name" class="aw-label">Author / Programme Name</label>
                    <input id="t_name" name="name" type="text" class="aw-input" required
                           placeholder="e.g. Participant, PBL Seminar 2025"
                           value="<?= htmlspecialchars($editing['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="aw-field">
                    <label for="t_meta" class="aw-label">Role / Designation</label>
                    <input id="t_meta" name="meta" type="text" class="aw-input"
                           placeholder="e.g. Secondary school teacher"
                           value="<?= htmlspecialchars($editing['meta'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="aw-field">
                    <label for="t_stars" class="aw-label">Rating (1–5)</label>
                    <select id="t_stars" name="stars" class="aw-select">
                        <?php $cur_stars = (int) ($editing['stars'] ?? 5); ?>
                        <?php for ($s = 5; $s >= 1; $s--): ?>
                            <option value="<?= $s ?>" <?= $cur_stars === $s ? 'selected' : '' ?>><?= $s ?> Stars</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="aw-field">
                    <label for="t_order" class="aw-label">Sort Order</label>
                    <input id="t_order" name="sort_order" type="number" min="0" class="aw-input aw-mono"
                           value="<?= (int) ($editing['sort_order'] ?? (count($rows) + 1)) ?>">
                </div>

                <div class="aw-field aw-field-full">
                    <label for="t_quote" class="aw-label">Quote</label>
                    <textarea id="t_quote" name="quote" rows="3" class="aw-textarea" required
                              placeholder="Enter participant testimonial quote..."><?= htmlspecialchars($editing['quote'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="aw-field">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;">
                        <input type="checkbox" name="is_active" value="1" <?= (!isset($editing) || (int) $editing['is_active'] === 1) ? 'checked' : '' ?>>
                        Published (visible on public website)
                    </label>
                </div>
            </div>

            <div class="aw-form-actions">
                <?php if ($editing): ?>
                    <a href="manage_testimonials.php" class="aw-btn aw-btn-quiet">Cancel</a>
                <?php endif; ?>
                <button type="submit" class="aw-btn aw-btn-primary">
                    <?= $editing ? 'Update Testimonial' : 'Add Testimonial' ?>
                </button>
            </div>
        </form>
    </div>
</section>

<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">All Testimonials</h3>
        <span class="aw-card-meta"><?= count($rows) ?> Records</span>
    </div>
    <div class="aw-table-wrap">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Author / Programme</th>
                    <th>Quote</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="aw-cell-mono">#<?= (int) $row['sort_order'] ?></td>
                            <td>
                                <div class="aw-cell-primary"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                <div style="font-size:11.5px;color:var(--aw-text-muted);"><?= htmlspecialchars($row['meta'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td style="max-width:420px;"><?= htmlspecialchars(mb_strimwidth($row['quote'], 0, 130, '…'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= (int) $row['stars'] ?>/5</td>
                            <td>
                                <?php if ((int) $row['is_active'] === 1): ?>
                                    <span class="aw-badge aw-badge-success">Published</span>
                                <?php else: ?>
                                    <span class="aw-badge aw-badge-warning">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="aw-row-actions">
                                    <a href="manage_testimonials.php?edit=<?= (int) $row['id'] ?>" class="aw-btn aw-btn-sm">Edit</a>
                                    <form method="POST" action="manage_testimonials.php" style="display:inline;">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-quiet">
                                            <?= (int) $row['is_active'] === 1 ? 'Hide' : 'Show' ?>
                                        </button>
                                    </form>
                                    <form method="POST" action="manage_testimonials.php" style="display:inline;" onsubmit="return confirm('Delete this testimonial?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">
                            No testimonials found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
if (isset($con)) {
    $con->close();
}
include_once('../include/footer.php');
?>
