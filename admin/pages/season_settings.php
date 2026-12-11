<?php
include_once('../include/header.php');
include_once(__DIR__ . '/../../include/connection.php');

$schema_sql = "CREATE TABLE IF NOT EXISTS site_seasonal_settings (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    active_season VARCHAR(16) NOT NULL DEFAULT 'off',
    animation_enabled TINYINT(1) NOT NULL DEFAULT 1,
    popup_enabled TINYINT(1) NOT NULL DEFAULT 0,
    popup_title VARCHAR(160) NOT NULL DEFAULT '',
    popup_message TEXT NOT NULL,
    popup_button_text VARCHAR(60) NOT NULL DEFAULT '',
    popup_button_url VARCHAR(500) NOT NULL DEFAULT '',
    popup_image VARCHAR(255) DEFAULT NULL,
    popup_delay SMALLINT UNSIGNED NOT NULL DEFAULT 1200,
    popup_frequency VARCHAR(16) NOT NULL DEFAULT 'session',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
$schema_ready = $con->query($schema_sql) !== false;
if ($schema_ready) {
    $con->query("INSERT IGNORE INTO site_seasonal_settings (id, active_season, animation_enabled, popup_enabled, popup_title, popup_message, popup_button_text, popup_button_url, popup_delay, popup_frequency) VALUES (1, 'off', 1, 0, 'A message from NVTI Baddegama', '', 'Learn more', '/pages/index.php', 1200, 'session')");
}

$settings = [
    'active_season' => 'off', 'animation_enabled' => 1, 'popup_enabled' => 0,
    'popup_title' => '', 'popup_message' => '', 'popup_button_text' => '',
    'popup_button_url' => '/pages/register.php', 'popup_image' => null,
    'popup_delay' => 1200, 'popup_frequency' => 'session', 'updated_at' => '',
];
if ($schema_ready) {
    $settings_result = $con->query('SELECT * FROM site_seasonal_settings WHERE id = 1 LIMIT 1');
    if ($settings_result && ($saved_settings = $settings_result->fetch_assoc())) {
        $settings = array_merge($settings, $saved_settings);
    }
}
if (empty($_SESSION['season_settings_csrf'])) {
    $_SESSION['season_settings_csrf'] = bin2hex(random_bytes(32));
}
$notice = $_SESSION['season_settings_notice'] ?? '';
unset($_SESSION['season_settings_notice']);
$season_names = ['off' => 'Off', 'christmas' => 'Christmas', 'new_year' => 'New Year', 'avurudu' => 'Avurudu', 'deepawali' => 'Deepawali'];
$season_labels = ['christmas' => 'Christmas snowfall', 'new_year' => 'New Year fireworks', 'avurudu' => 'Avurudu food animation', 'deepawali' => 'Deepawali diya lights'];
$season_icons = ['christmas' => '🎄', 'new_year' => '🎆', 'avurudu' => '🌼', 'deepawali' => '🪔'];
$season_preview_icon = $season_icons[$settings['active_season']] ?? '✨';
$preview_image = '';
if (!empty($settings['popup_image'])) {
    $preview_image = '/admin/uploads/seasonal/' . rawurlencode(basename(str_replace('\\', '/', (string)$settings['popup_image'])));
}
?>

<style>
.season-admin-shell{max-width:1280px;margin:0 auto}.season-admin-title{color:#231719;font-size:1.8rem;font-weight:800;letter-spacing:-.04em}.season-admin-subtitle{max-width:700px;color:#6e5e61}.season-admin-card{border:1px solid #e8dedd;border-radius:20px;background:#fff;box-shadow:0 14px 38px rgba(92,20,36,.08)}.season-admin-label{display:grid;gap:7px;color:#39282c;font-size:.88rem;font-weight:700}.season-admin-label input,.season-admin-label select,.season-admin-label textarea{width:100%;min-height:46px;padding:10px 12px;border:1px solid #e8dedd;border-radius:12px;background:#fbf7f6;color:#231719;font:inherit}.season-admin-label textarea{min-height:110px;resize:vertical}.season-admin-help{color:#6e5e61;font-size:.78rem;font-weight:400}.season-admin-toggle{display:flex;align-items:flex-start;gap:12px;padding:14px;border:1px solid #e8dedd;border-radius:14px;background:#fbf7f6}.season-admin-toggle input{width:18px;height:18px;margin-top:2px;accent-color:#8a1f37}.season-admin-save{min-height:48px;padding:0 22px;border:0;border-radius:14px;background:#8a1f37;color:#fff;font-weight:750;cursor:pointer}.season-admin-save:hover{background:#701729}.season-banner-preview{position:relative;display:grid;min-height:280px;align-content:end;overflow:hidden;border-radius:18px;background:linear-gradient(135deg,#4a0f1d,#8a1f37);color:#fff}.season-banner-preview img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.48}.season-banner-preview::after{position:absolute;inset:0;background:linear-gradient(0deg,rgba(20,7,12,.92),rgba(20,7,12,.06));content:""}.season-preview-copy{position:relative;z-index:1;padding:24px}.season-preview-copy small{color:#d99b9e;font-weight:800;letter-spacing:.12em;text-transform:uppercase}.season-preview-copy h3{margin:8px 0;color:#fff;font-size:1.45rem;font-weight:800}.season-preview-copy p{margin:0;color:rgba(255,255,255,.82)}.season-preview-copy span{display:inline-flex;margin-top:17px;padding:9px 14px;border-radius:10px;background:#8a1f37;color:#fff;font-size:.85rem;font-weight:700}.season-setup-warning{padding:16px;border:1px solid #f0c987;border-radius:12px;background:#fff7e8;color:#75480b}.season-mode-options{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.season-mode-option{position:relative;min-width:0}.season-mode-option input{position:absolute;width:1px;height:1px;opacity:0}.season-mode-option>span{display:flex;min-height:62px;align-items:center;gap:10px;padding:10px 13px;border:1px solid #e8dedd;border-radius:14px;background:#fbf7f6;color:#39282c;font-size:.9rem;font-weight:750;cursor:pointer}.season-mode-option>span::before{display:grid;width:22px;height:22px;flex:none;place-items:center;border:1px solid #c7b6b9;border-radius:50%;background:#fff;content:""}.season-mode-option input:checked+span{border-color:#8a1f37;background:#f8e9eb;color:#701729;box-shadow:0 5px 16px rgba(138,31,55,.1)}.season-mode-option input:checked+span::before{border:6px solid #8a1f37}.season-mode-option input:focus-visible+span{outline:3px solid #d99b9e;outline-offset:3px}.season-effect-preview{position:relative;display:flex;min-height:168px;align-items:end;overflow:hidden;border-radius:16px;background:linear-gradient(145deg,#4a0f1d,#8a1f37 70%,#701729);color:#fff}.season-preview-canvas{position:absolute!important;z-index:1;inset:0!important;width:100%!important;height:100%!important;pointer-events:none}.season-effect-preview-copy{position:relative;z-index:2;padding:17px}.season-effect-preview-copy strong{display:block;color:#fff;font-size:1rem}.season-effect-preview-copy span{display:block;margin-top:3px;color:rgba(255,255,255,.78);font-size:.8rem}.season-setup-warning{padding:16px;border:1px solid #f0c987;border-radius:12px;background:#fff7e8;color:#75480b}@media(max-width:700px){.season-mode-options{grid-template-columns:1fr}.season-effect-preview{min-height:145px}}
.season-mode-options{grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr))}
.season-mode-options{grid-template-columns:repeat(3,minmax(0,1fr))}.season-banner-preview{display:flex;width:min(100%,440px);min-height:0;flex-direction:column;align-content:initial;margin-inline:auto;border:1px solid #39272b;background:#1a1416}.season-banner-preview::after{display:none}.season-banner-preview-image{position:relative;width:100%;aspect-ratio:2/1;flex:none;overflow:hidden;background:#4a0f1d}.season-banner-preview-image img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:1}.season-preview-icon{position:relative;z-index:1;display:grid;width:62px;height:62px;flex:none;place-items:center;align-self:center;margin:-31px auto 0;border:8px solid #1a1416;border-radius:50%;background:#261b1e;font-size:1.4rem}.season-preview-copy{z-index:1;align-self:stretch;padding:9px 24px 24px;background:#1a1416;text-align:center}.season-preview-copy small{display:none}.season-preview-copy h3{margin:0;color:#fff;font-family:Merriweather,Georgia,serif;font-size:1.45rem;font-weight:800}.season-preview-copy p{margin:10px 0 0;color:#b9adaf}.season-preview-copy span{justify-content:center;margin-top:16px;padding:0 20px;min-height:46px;border-radius:12px;background:#8a1f37;color:#fff}
@media(max-width:700px){.season-mode-options{grid-template-columns:1fr}}
</style>

<section class="season-admin-shell">
    <header class="mb-7">
        <p class="text-sm font-bold uppercase tracking-[.14em] text-rose-800">Site experience</p>
        <h2 class="season-admin-title mt-2">Season & popup controls</h2>
        <p class="season-admin-subtitle mt-2">Choose a seasonal effect for the public site and create a reusable announcement banner.</p>
    </header>

    <?php if ($notice !== ''): ?>
        <div class="mb-5 rounded-xl border px-4 py-3 <?php echo str_starts_with($notice, 'Error:') ? 'border-red-300 bg-red-50 text-red-800' : 'border-green-300 bg-green-50 text-green-800'; ?>" role="status"><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if (!$schema_ready): ?>
        <div class="season-setup-warning mb-5" role="alert">The seasonal settings table could not be created. Ask your database administrator to apply <code>Detabase/migrations/20261208_add_seasonal_site_controls.sql</code>.</div>
    <?php else: ?>
        <form class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,.8fr)]" action="../lib/season_settings_handler.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['season_settings_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

            <section class="season-admin-card space-y-5 p-5 md:p-7 xl:col-span-2" aria-labelledby="season-switch-title">
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1.25fr)_minmax(280px,.75fr)] lg:items-center">
                    <div class="space-y-4">
                        <div>
                            <h3 id="season-switch-title" class="text-xl font-bold text-gray-900">Season switch</h3>
                            <p class="mt-1 text-sm text-gray-600">Choose a festival effect for the public site: snowfall, fireworks, Avurudu foods, or glowing Deepawali lamps.</p>
                        </div>
                        <fieldset>
                            <legend class="mb-2 text-xs font-bold uppercase tracking-wider text-gray-500">Select a season</legend>
                            <div class="season-mode-options">
                                <?php foreach ($season_names as $season_value => $season_label): ?>
                                    <label class="season-mode-option">
                                        <input type="radio" name="active_season" value="<?php echo $season_value; ?>" data-season-choice <?php echo $settings['active_season'] === $season_value ? 'checked' : ''; ?>>
                                        <span><?php echo $season_label; ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                        <label class="season-admin-toggle">
                            <input type="checkbox" name="animation_enabled" value="1" <?php echo (int)$settings['animation_enabled'] === 1 ? 'checked' : ''; ?>>
                            <span><strong class="block text-sm text-gray-900">Enable animation on the public site</strong><span class="season-admin-help">The preview remains visible here, even when the public effect is disabled.</span></span>
                        </label>
                    </div>
                    <div class="season-effect-preview" aria-label="Season animation preview">
                        <canvas class="site-seasonal-canvas season-preview-canvas" id="season-preview-canvas" data-season="<?php echo htmlspecialchars($settings['active_season'], ENT_QUOTES, 'UTF-8'); ?>" data-preview="true" aria-hidden="true"></canvas>
                        <div class="season-effect-preview-copy"><strong data-season-preview-title><?php echo htmlspecialchars($season_labels[$settings['active_season']] ?? 'Season effects are off', ENT_QUOTES, 'UTF-8'); ?></strong><span data-season-preview-note><?php echo $settings['active_season'] === 'off' ? 'Choose a season to preview its effect.' : 'Live preview · public effect follows the switch above.'; ?></span></div>
                    </div>
                </div>
            </section>

            <div class="season-admin-card space-y-6 p-5 md:p-7">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Popup banner</h3>
                    <p class="mt-1 text-sm text-gray-600">Customize an announcement shown on public pages.</p>
                </div>
                <label class="season-admin-label" for="popup-enabled">
                    <span>Popup banner</span>
                    <select id="popup-enabled" name="popup_enabled">
                        <option value="0" <?php echo (int)$settings['popup_enabled'] === 0 ? 'selected' : ''; ?>>Hidden</option>
                        <option value="1" <?php echo (int)$settings['popup_enabled'] === 1 ? 'selected' : ''; ?>>Show on public pages</option>
                    </select>
                </label>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <label class="season-admin-label" for="popup-title">Banner title
                        <input id="popup-title" name="popup_title" type="text" maxlength="160" value="<?php echo htmlspecialchars((string)$settings['popup_title'], ENT_QUOTES, 'UTF-8'); ?>" data-preview-title>
                    </label>
                    <label class="season-admin-label" for="popup-delay">Show after
                        <select id="popup-delay" name="popup_delay">
                            <?php foreach ([0 => 'Immediately', 1200 => '1 second', 3000 => '3 seconds', 5000 => '5 seconds'] as $delay_value => $delay_label): ?>
                                <option value="<?php echo $delay_value; ?>" <?php echo (int)$settings['popup_delay'] === $delay_value ? 'selected' : ''; ?>><?php echo $delay_label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <label class="season-admin-label" for="popup-message">Message
                    <textarea id="popup-message" name="popup_message" maxlength="1500" data-preview-message><?php echo htmlspecialchars((string)$settings['popup_message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </label>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <label class="season-admin-label" for="popup-button-text">Button label
                        <input id="popup-button-text" name="popup_button_text" type="text" maxlength="60" value="<?php echo htmlspecialchars((string)$settings['popup_button_text'], ENT_QUOTES, 'UTF-8'); ?>" data-preview-button>
                    </label>
                    <label class="season-admin-label" for="popup-button-url">Button link
                        <input id="popup-button-url" name="popup_button_url" type="text" maxlength="500" value="<?php echo htmlspecialchars((string)$settings['popup_button_url'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="/pages/register.php">
                    </label>
                </div>

                <label class="season-admin-label" for="popup-frequency">How often to show
                    <select id="popup-frequency" name="popup_frequency">
                        <option value="session" <?php echo $settings['popup_frequency'] === 'session' ? 'selected' : ''; ?>>Once per browser session</option>
                        <option value="once" <?php echo $settings['popup_frequency'] === 'once' ? 'selected' : ''; ?>>Once per visitor</option>
                        <option value="always" <?php echo $settings['popup_frequency'] === 'always' ? 'selected' : ''; ?>>Every page visit</option>
                    </select>
                </label>

                <label class="season-admin-label" for="popup-image">Banner image (optional, JPG/PNG/WebP up to 4 MB)
                    <input id="popup-image" name="popup_image" type="file" accept="image/jpeg,image/png,image/webp">
                </label>
                <?php if ($preview_image !== ''): ?>
                    <label class="season-admin-toggle"><input type="checkbox" name="remove_popup_image" value="1"><span><strong class="block text-sm text-gray-900">Remove current image</strong><span class="season-admin-help">The banner will use the maroon gradient after saving.</span></span></label>
                <?php endif; ?>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-200 pt-5">
                    <span class="text-xs text-gray-500">Saving updates the public site immediately.</span>
                    <button class="season-admin-save" type="submit">Save seasonal settings</button>
                </div>
            </div>

            <aside class="season-admin-card h-fit p-5 md:p-7" aria-label="Popup preview">
                <h3 class="mb-4 text-xl font-bold text-gray-900">Live banner preview</h3>
                <div class="season-banner-preview" data-preview-season="<?php echo htmlspecialchars($settings['active_season'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="season-banner-preview-image">
                        <?php if ($preview_image !== ''): ?><img src="<?php echo htmlspecialchars($preview_image, ENT_QUOTES, 'UTF-8'); ?>" alt="" data-preview-image><?php else: ?><img src="" alt="" data-preview-image hidden><?php endif; ?>
                    </div>
                    <div class="season-preview-icon" data-preview-season-icon aria-hidden="true"><?php echo $season_preview_icon; ?></div>
                    <div class="season-preview-copy"><small>NVTI Baddegama</small><h3 data-preview-title-output><?php echo htmlspecialchars((string)$settings['popup_title'] ?: 'Your banner title', ENT_QUOTES, 'UTF-8'); ?></h3><p data-preview-message-output><?php echo nl2br(htmlspecialchars((string)$settings['popup_message'] ?: 'Your announcement will appear here.', ENT_QUOTES, 'UTF-8')); ?></p><span data-preview-button-output><?php echo htmlspecialchars((string)$settings['popup_button_text'] ?: 'Button label', ENT_QUOTES, 'UTF-8'); ?> →</span></div>
                </div>
                <p class="mt-4 text-sm text-gray-600">This preview shows how the uploaded image, message and button fit the public popup. Seasonal effects display across the public site.</p>
            </aside>
        </form>
    <?php endif; ?>
</section>

<script>
(() => {
    const title = document.querySelector('[data-preview-title]');
    const message = document.querySelector('[data-preview-message]');
    const button = document.querySelector('[data-preview-button]');
    const imageInput = document.getElementById('popup-image');
    const titleOutput = document.querySelector('[data-preview-title-output]');
    const messageOutput = document.querySelector('[data-preview-message-output]');
    const buttonOutput = document.querySelector('[data-preview-button-output]');
    const imageOutput = document.querySelector('[data-preview-image]');
    const seasonCanvas = document.getElementById('season-preview-canvas');
    const seasonIcon = document.querySelector('[data-preview-season-icon]');
    const seasonTitle = document.querySelector('[data-season-preview-title]');
    const seasonNote = document.querySelector('[data-season-preview-note]');
    title?.addEventListener('input', () => { titleOutput.textContent = title.value || 'Your banner title'; });
    message?.addEventListener('input', () => { messageOutput.textContent = message.value || 'Your announcement will appear here.'; });
    button?.addEventListener('input', () => { buttonOutput.textContent = (button.value || 'Button label') + ' →'; });
    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file || !imageOutput) return;
        imageOutput.src = URL.createObjectURL(file);
        imageOutput.hidden = false;
    });
    document.querySelectorAll('[data-season-choice]').forEach((choice) => choice.addEventListener('change', () => {
        const selected = document.querySelector('[data-season-choice]:checked')?.value || 'off';
        if (seasonCanvas) {
            seasonCanvas.dataset.season = selected;
            seasonCanvas.style.display = selected === 'off' ? 'none' : 'block';
        }
        const seasonIcons = { christmas: '🎄', new_year: '🎆', avurudu: '🌼', deepawali: '🪔' };
        const seasonTitles = { christmas: 'Christmas snowfall', new_year: 'New Year fireworks', avurudu: 'Avurudu food animation', deepawali: 'Deepawali diya lights' };
        if (seasonIcon) seasonIcon.textContent = seasonIcons[selected] || '✨';
        if (seasonTitle) seasonTitle.textContent = seasonTitles[selected] || 'Season effects are off';
        if (seasonNote) seasonNote.textContent = selected === 'off' ? 'Choose a season to preview its effect.' : 'Live preview · public effect follows the switch above.';
    }));
})();
</script>
<script src="/js/seasonal-effects.js?v=<?php echo (int) @filemtime(__DIR__ . '/../../js/seasonal-effects.js'); ?>" defer></script>

<?php include_once('../include/footer.php'); ?>
