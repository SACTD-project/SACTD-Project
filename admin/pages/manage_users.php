<?php
$PAGE_TITLE = 'Users & Roles';
include_once('../include/header.php');
include_once('../../include/connection.php');
include_once('../include/activity_logger.php');

$message = '';
$message_type = '';
$current_user = $_SESSION['admin_username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($con) && !$con->connect_errno) {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_user') {
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $serviceid = trim($_POST['serviceid'] ?? '');
        $role      = in_array($_POST['type'] ?? 'admin', ['admin', 'editor', 'hr', 'author'], true) ? $_POST['type'] : 'admin';
        $password  = $_POST['password'] ?? '';

        if ($username === '' || $email === '' || strlen($password) < 6) {
            $message = 'Username, valid email, and a password of at least 6 characters are required.';
            $message_type = 'danger';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $con->prepare("INSERT INTO admin (username, email, password, serviceid, type) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param('sssss', $username, $email, $hash, $serviceid, $role);
                if ($stmt->execute()) {
                    $message = "User '$username' created.";
                    $message_type = 'success';
                    aw_log_activity($con, 'CREATE', 'User', "Created admin user '$username' ($role)");
                } else {
                    $message = 'Could not create user: ' . $stmt->error;
                    $message_type = 'danger';
                }
                $stmt->close();
            }
        }
    } elseif ($action === 'delete_user') {
        $username = trim($_POST['username'] ?? '');
        if ($username === '' || strcasecmp($username, $current_user) === 0) {
            $message = 'You cannot delete the currently signed-in account.';
            $message_type = 'danger';
        } else {
            $stmt = $con->prepare("DELETE FROM admin WHERE username = ?");
            if ($stmt) {
                $stmt->bind_param('s', $username);
                if ($stmt->execute()) {
                    $message = "User '$username' deleted.";
                    $message_type = 'success';
                    aw_log_activity($con, 'DELETE', 'User', "Deleted admin user '$username'");
                }
                $stmt->close();
            }
        }
    }
}

$users = [];
if (isset($con) && !$con->connect_errno) {
    if ($r = @$con->query("SELECT username, email, serviceid, type FROM admin ORDER BY username ASC")) {
        while ($row = $r->fetch_assoc()) $users[] = $row;
    }
}
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Access Control · Accounts</p>
        <h2 class="aw-page-title">Users &amp; Roles</h2>
        <p class="aw-page-sub">Manage administrator, editor, HR, and author accounts with workspace access.</p>
    </div>
    <span class="aw-badge"><?= count($users) ?> Accounts</span>
</div>

<?php if ($message !== ''): ?>
    <div class="aw-alert aw-alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="aw-card" style="margin-bottom:20px;">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Add Workspace User</h3>
        <span class="aw-card-meta">New Account</span>
    </div>
    <div class="aw-card-body">
        <form method="POST" action="manage_users.php">
            <input type="hidden" name="action" value="add_user">
            <div class="aw-form-grid">
                <div class="aw-field">
                    <label class="aw-label">Username</label>
                    <input name="username" type="text" class="aw-input" required placeholder="e.g. sactd_editor">
                </div>
                <div class="aw-field">
                    <label class="aw-label">Email Address</label>
                    <input name="email" type="email" class="aw-input" required placeholder="name@sactd.edu.lk">
                </div>
                <div class="aw-field">
                    <label class="aw-label">Service ID</label>
                    <input name="serviceid" type="text" class="aw-input aw-mono" placeholder="e.g. S002">
                </div>
                <div class="aw-field">
                    <label class="aw-label">Role</label>
                    <select name="type" class="aw-select">
                        <option value="admin">Administrator</option>
                        <option value="editor">Editor</option>
                        <option value="hr">HR Manager</option>
                        <option value="author">Author</option>
                    </select>
                </div>
                <div class="aw-field">
                    <label class="aw-label">Password (min 6 chars)</label>
                    <input name="password" type="password" class="aw-input" minlength="6" required>
                </div>
            </div>
            <div class="aw-form-actions">
                <button type="submit" class="aw-btn aw-btn-primary">Create User</button>
            </div>
        </form>
    </div>
</section>

<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Registered Accounts</h3>
        <span class="aw-card-meta"><?= count($users) ?> Users</span>
    </div>
    <div class="aw-table-wrap">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Service ID</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="aw-cell-primary">
                            <?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if (strcasecmp($u['username'], $current_user) === 0): ?>
                                <span class="aw-badge aw-badge-success" style="margin-left:6px;">You</span>
                            <?php endif; ?>
                        </td>
                        <td class="aw-cell-mono"><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="aw-cell-mono"><?= htmlspecialchars($u['serviceid'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="aw-badge"><?= htmlspecialchars(strtoupper($u['type']), ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <?php if (strcasecmp($u['username'], $current_user) !== 0): ?>
                                <form method="POST" action="manage_users.php" onsubmit="return confirm('Delete user <?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?>?');">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="username" value="<?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="aw-btn aw-btn-sm aw-btn-danger">Delete</button>
                                </form>
                            <?php else: ?>
                                <a href="profile_update.php" class="aw-btn aw-btn-sm">Profile</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
if (isset($con)) $con->close();
include_once('../include/footer.php');
?>
