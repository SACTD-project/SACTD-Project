<?php
$PAGE_TITLE = 'Job Openings';
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once('../include/activity_logger.php');

$message = '';
$message_type = '';
$active_tab = $_GET['tab'] ?? 'openings';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($con) && !$con->connect_errno) {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_job') {
        $id          = (int) ($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $department  = trim($_POST['department'] ?? 'Administration');
        $location    = trim($_POST['location'] ?? 'Meepe, Padukka, Sri Lanka');
        $emp_type    = trim($_POST['employment_type'] ?? 'Full-time');
        $closing     = trim($_POST['closing_date'] ?? '') ?: null;
        $description = trim($_POST['description'] ?? '');
        $status      = in_array($_POST['status'] ?? 'open', ['open', 'draft', 'closed'], true) ? $_POST['status'] : 'open';

        if ($title === '' || $description === '') {
            $message = 'Job title and description are required.';
            $message_type = 'danger';
        } elseif ($id > 0) {
            $stmt = $con->prepare("UPDATE job_openings SET title = ?, department = ?, location = ?, employment_type = ?, closing_date = ?, description = ?, status = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('sssssssi', $title, $department, $location, $emp_type, $closing, $description, $status, $id);
                if ($stmt->execute()) {
                    $message = 'Job opening updated.';
                    $message_type = 'success';
                    aw_log_activity($con, 'UPDATE', 'Job Opening', "Updated vacancy #$id ($title)");
                }
                $stmt->close();
            }
        } else {
            $stmt = $con->prepare("INSERT INTO job_openings (title, department, location, employment_type, closing_date, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param('sssssss', $title, $department, $location, $emp_type, $closing, $description, $status);
                if ($stmt->execute()) {
                    $message = 'Job opening published.';
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'Job Opening', "Created vacancy: $title");
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_job') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $con->prepare("DELETE FROM job_openings WHERE id = ?");
            if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
            $message = 'Job opening deleted.';
            $message_type = 'success';
            aw_log_activity($con, 'DELETE', 'Job Opening', "Deleted vacancy #$id");
        }
    } elseif ($action === 'update_application') {
        $active_tab = 'applications';
        $app_id = (int) ($_POST['id'] ?? 0);
        $status = in_array($_POST['status'] ?? 'reviewed', ['new', 'shortlisted', 'reviewed', 'rejected'], true) ? $_POST['status'] : 'reviewed';
        if ($app_id > 0) {
            $stmt = $con->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
            if ($stmt) { $stmt->bind_param('si', $status, $app_id); $stmt->execute(); $stmt->close(); }
            $message = 'Application status updated.';
            $message_type = 'success';
            aw_log_activity($con, 'UPDATE', 'Job Application', "Set application #$app_id status to $status");
        }
    }
}

$editing = null;
if (isset($_GET['edit']) && isset($con) && !$con->connect_errno) {
    $edit_id = (int) $_GET['edit'];
    $stmt = @$con->prepare("SELECT * FROM job_openings WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $edit_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) $editing = $res->fetch_assoc();
        $stmt->close();
    }
}

$jobs = [];
$applications = [];
if (isset($con) && !$con->connect_errno) {
    if ($r = @$con->query("SELECT * FROM job_openings ORDER BY created_at DESC, id DESC")) {
        while ($row = $r->fetch_assoc()) $jobs[] = $row;
    }
    if ($r = @$con->query("SELECT a.*, j.title AS job_title FROM job_applications a LEFT JOIN job_openings j ON j.id = a.job_id ORDER BY a.applied_at DESC")) {
        while ($row = $r->fetch_assoc()) $applications[] = $row;
    }
}

$open_count = count(array_filter($jobs, fn($j) => $j['status'] === 'open'));
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Recruitment · Careers</p>
        <h2 class="aw-page-title">Job Openings &amp; Applications</h2>
        <p class="aw-page-sub">Publish institutional vacancies and review incoming candidate applications.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <span class="aw-badge aw-badge-success"><?= $open_count ?> Open</span>
        <span class="aw-badge"><?= count($applications) ?> Applications</span>
    </div>
</div>

<?php if ($message !== ''): ?>
    <div class="aw-alert aw-alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="aw-card">
    <div class="aw-card-body">
        <div class="aw-tabs" role="tablist">
            <button type="button" class="aw-tab <?= $active_tab === 'openings' ? 'is-active' : '' ?>" data-tab-target="tab-openings">
                Job Openings (<?= count($jobs) ?>)
            </button>
            <button type="button" class="aw-tab <?= $active_tab === 'applications' ? 'is-active' : '' ?>" data-tab-target="tab-applications">
                Applications (<?= count($applications) ?>)
            </button>
        </div>

        <!-- TAB 1: JOB OPENINGS -->
        <div id="tab-openings" class="aw-tab-panel <?= $active_tab === 'openings' ? 'is-active' : '' ?>">
            <form method="POST" action="manage_jobs.php?tab=openings" style="margin-bottom:22px;">
                <input type="hidden" name="action" value="save_job">
                <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label class="aw-label">Position Title</label>
                        <input name="title" type="text" class="aw-input" required
                               placeholder="e.g. Deputy Director General (Admin and Finance)"
                               value="<?= htmlspecialchars($editing['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Department</label>
                        <input name="department" type="text" class="aw-input"
                               value="<?= htmlspecialchars($editing['department'] ?? 'Administration & Finance', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Location</label>
                        <input name="location" type="text" class="aw-input"
                               value="<?= htmlspecialchars($editing['location'] ?? 'Meepe, Padukka, Sri Lanka', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Employment Type</label>
                        <select name="employment_type" class="aw-select">
                            <?php $cur_type = $editing['employment_type'] ?? 'Full-time'; ?>
                            <?php foreach (['Full-time', 'Contract', 'Part-time', 'Consultancy'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $cur_type === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Closing Date</label>
                        <input name="closing_date" type="date" class="aw-input aw-mono"
                               value="<?= htmlspecialchars($editing['closing_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="aw-field">
                        <label class="aw-label">Status</label>
                        <select name="status" class="aw-select">
                            <?php $cur_status = $editing['status'] ?? 'open'; ?>
                            <option value="open" <?= $cur_status === 'open' ? 'selected' : '' ?>>Open</option>
                            <option value="draft" <?= $cur_status === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="closed" <?= $cur_status === 'closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>
                    <div class="aw-field aw-field-full">
                        <label class="aw-label">Job Description &amp; Requirements</label>
                        <textarea name="description" rows="3" class="aw-textarea" required><?= htmlspecialchars($editing['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="aw-form-actions">
                    <?php if ($editing): ?>
                        <a href="manage_jobs.php" class="aw-btn aw-btn-quiet">Cancel</a>
                    <?php endif; ?>
                    <button type="submit" class="aw-btn aw-btn-primary">
                        <?= $editing ? 'Update Vacancy' : 'Add Vacancy' ?>
                    </button>
                </div>
            </form>

            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Closing Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jobs)): ?>
                            <?php foreach ($jobs as $j): ?>
                                <tr>
                                    <td class="aw-cell-primary"><?= htmlspecialchars($j['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($j['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="aw-cell-mono"><?= htmlspecialchars($j['employment_type'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="aw-cell-mono"><?= $j['closing_date'] ? htmlspecialchars($j['closing_date'], ENT_QUOTES, 'UTF-8') : '—' ?></td>
                                    <td>
                                        <?php
                                        $badge = $j['status'] === 'open' ? 'aw-badge-success' : ($j['status'] === 'draft' ? 'aw-badge-warning' : 'aw-badge-danger');
                                        ?>
                                        <span class="aw-badge <?= $badge ?>"><?= htmlspecialchars($j['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td>
                                        <div class="aw-row-actions">
                                            <a href="manage_jobs.php?edit=<?= (int) $j['id'] ?>" class="aw-btn aw-btn-sm">Edit</a>
                                            <form method="POST" action="manage_jobs.php" style="display:inline;" onsubmit="return confirm('Delete this vacancy?');">
                                                <input type="hidden" name="action" value="delete_job">
                                                <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                                                <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">No job openings yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: APPLICATIONS -->
        <div id="tab-applications" class="aw-tab-panel <?= $active_tab === 'applications' ? 'is-active' : '' ?>">
            <div class="aw-table-wrap">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Position</th>
                            <th>Contact</th>
                            <th>Applied</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($applications)): ?>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td class="aw-cell-primary"><?= htmlspecialchars($app['applicant_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($app['job_title'] ?? ('Job #' . $app['job_id']), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="aw-cell-mono"><?= htmlspecialchars($app['applicant_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="aw-cell-mono"><?= date('Y-m-d', strtotime($app['applied_at'])) ?></td>
                                    <td><span class="aw-badge"><?= htmlspecialchars($app['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td>
                                        <form method="POST" action="manage_jobs.php?tab=applications" style="display:flex;gap:6px;align-items:center;">
                                            <input type="hidden" name="action" value="update_application">
                                            <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                                            <select name="status" class="aw-select" style="width:auto;padding:4px 8px;font-size:12px;">
                                                <?php foreach (['new', 'shortlisted', 'reviewed', 'rejected'] as $st): ?>
                                                    <option value="<?= $st ?>" <?= $app['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="aw-btn aw-btn-sm">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">
                                    No job applications received yet.
                                </td>
                            </tr>
                        <?php endif; ?>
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
