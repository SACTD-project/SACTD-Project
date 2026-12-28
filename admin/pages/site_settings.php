<?php
$PAGE_TITLE = 'Site Settings';
include_once('../include/header.php');
include_once('../../include/connection.php');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_settings') {
    $fields = [
        'site_name'      => trim($_POST['site_name'] ?? ''),
        'site_short'     => trim($_POST['site_short'] ?? ''),
        'site_tagline'   => trim($_POST['site_tagline'] ?? ''),
        'site_sub'       => trim($_POST['site_sub'] ?? ''),
        'site_phone'     => trim($_POST['site_phone'] ?? ''),
        'site_phone_raw' => trim($_POST['site_phone_raw'] ?? ''),
        'site_email'     => trim($_POST['site_email'] ?? ''),
        'site_fb'        => trim($_POST['site_fb'] ?? ''),
        'site_address'   => trim($_POST['site_address'] ?? ''),
        'site_map'       => trim($_POST['site_map'] ?? ''),
        'prospectus_url' => trim($_POST['prospectus_url'] ?? ''),
    ];

    $cols = array_keys($fields);
    $values = array_values($fields);
    $placeholders = implode(', ', array_fill(0, count($cols), '?'));
    $update_parts = array_map(static function (string $col): string {
        return "`$col` = VALUES(`$col`)";
    }, $cols);
    $types = str_repeat('s', count($cols));

    $sql = "INSERT INTO site_settings (id, " . implode(', ', $cols) . ")
            VALUES (1, $placeholders)
            ON DUPLICATE KEY UPDATE " . implode(', ', $update_parts);
    $stmt = $con->prepare($sql);
    if ($stmt) {
        $stmt->bind_param($types, ...$values);
        if ($stmt->execute()) {
            $message = 'Site settings updated successfully.';
            $message_type = 'success';
        } else {
            $message = 'Error updating settings: ' . $stmt->error;
            $message_type = 'danger';
        }
        $stmt->close();
    } else {
        $message = 'Error preparing query: ' . $con->error;
        $message_type = 'danger';
    }
}

$settings = [];
if (isset($con) && !$con->connect_errno) {
    $result = @$con->query("SELECT * FROM site_settings WHERE id = 1 LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $settings = $result->fetch_assoc();
    }
}
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Configuration · Public Site</p>
        <h2 class="aw-page-title">Site Settings</h2>
        <p class="aw-page-sub">Manage institutional identity, contact details, and public prospectus links.</p>
    </div>
    <a href="../../index.php" target="_blank" rel="noopener" class="aw-btn">Preview Site</a>
</div>

<?php if ($message !== ''): ?>
    <div class="aw-alert aw-alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Global Website Metadata</h3>
        <span class="aw-card-meta">Record #1</span>
    </div>

    <div class="aw-card-body">
        <!-- Folder-style bottom-bordered tabs -->
        <div class="aw-tabs" role="tablist" aria-label="Settings sections">
            <button type="button" class="aw-tab is-active" role="tab" aria-selected="true" data-tab-target="tab-identity">
                Identity
            </button>
            <button type="button" class="aw-tab" role="tab" aria-selected="false" data-tab-target="tab-contact">
                Contact &amp; Social
            </button>
            <button type="button" class="aw-tab" role="tab" aria-selected="false" data-tab-target="tab-location">
                Location &amp; Prospectus
            </button>
        </div>

        <form method="POST" action="site_settings.php">
            <input type="hidden" name="action" value="update_settings">

            <!-- Tab 1: Identity -->
            <div id="tab-identity" class="aw-tab-panel is-active" role="tabpanel">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label for="site_name" class="aw-label">Site Name</label>
                        <input id="site_name" type="text" name="site_name" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="aw-field">
                        <label for="site_short" class="aw-label">Short Name</label>
                        <input id="site_short" type="text" name="site_short" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_short'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="aw-field">
                        <label for="site_tagline" class="aw-label">Tagline</label>
                        <input id="site_tagline" type="text" name="site_tagline" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_tagline'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field">
                        <label for="site_sub" class="aw-label">Footer Subtitle</label>
                        <input id="site_sub" type="text" name="site_sub" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_sub'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </div>

            <!-- Tab 2: Contact & Social -->
            <div id="tab-contact" class="aw-tab-panel" role="tabpanel">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label for="site_phone" class="aw-label">Phone (Display)</label>
                        <input id="site_phone" type="text" name="site_phone" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field">
                        <label for="site_phone_raw" class="aw-label">Phone (Raw tel: Link)</label>
                        <input id="site_phone_raw" type="text" name="site_phone_raw" class="aw-input aw-mono"
                               value="<?= htmlspecialchars($settings['site_phone_raw'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field">
                        <label for="site_email" class="aw-label">Official Email</label>
                        <input id="site_email" type="email" name="site_email" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field">
                        <label for="site_fb" class="aw-label">Facebook Page URL</label>
                        <input id="site_fb" type="url" name="site_fb" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_fb'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </div>

            <!-- Tab 3: Location & Prospectus -->
            <div id="tab-location" class="aw-tab-panel" role="tabpanel">
                <div class="aw-form-grid">
                    <div class="aw-field">
                        <label for="site_address" class="aw-label">Address</label>
                        <input id="site_address" type="text" name="site_address" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_address'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field">
                        <label for="site_map" class="aw-label">Google Maps URL</label>
                        <input id="site_map" type="url" name="site_map" class="aw-input"
                               value="<?= htmlspecialchars($settings['site_map'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="aw-field aw-field-full">
                        <label for="prospectus_url" class="aw-label">Prospectus PDF URL</label>
                        <input id="prospectus_url" type="url" name="prospectus_url" class="aw-input"
                               value="<?= htmlspecialchars($settings['prospectus_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <span class="aw-help">Direct URL linked from homepage and footer prospectus buttons.</span>
                    </div>
                </div>
            </div>

            <div class="aw-form-actions">
                <button type="reset" class="aw-btn aw-btn-quiet">Reset</button>
                <button type="submit" class="aw-btn aw-btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('[data-tab-target]');
    var panels = document.querySelectorAll('.aw-tab-panel');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var targetId = tab.getAttribute('data-tab-target');
            tabs.forEach(function (t) {
                var active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            panels.forEach(function (panel) {
                panel.classList.toggle('is-active', panel.id === targetId);
            });
        });
    });
});
</script>

<?php
if (isset($con)) {
    $con->close();
}
include_once('../include/footer.php');
?>
