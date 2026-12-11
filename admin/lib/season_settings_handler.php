<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_username'])) {
    header('Location: ../../log/login.php?error=Please_Login');
    exit();
}

include_once(__DIR__ . '/../../include/connection.php');

function seasonSettingsRedirect(): void
{
    header('Location: ../pages/season_settings.php');
    exit();
}

function seasonSettingsFail(string $message): void
{
    $_SESSION['season_settings_notice'] = 'Error: ' . $message;
    seasonSettingsRedirect();
}

function seasonSettingsSafeUrl(string $url): bool
{
    if ($url === '') {
        return true;
    }
    if (preg_match('/[\r\n\\]/', $url) || str_starts_with($url, '//')) {
        return false;
    }
    $scheme = parse_url($url, PHP_URL_SCHEME);
    if ($scheme !== null) {
        return in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true);
    }
    return preg_match('/^[\/#?A-Za-z0-9_.~-]/', $url) === 1;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    seasonSettingsFail('Submit the settings form to save changes.');
}

$posted_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (empty($_SESSION['season_settings_csrf']) || !hash_equals($_SESSION['season_settings_csrf'], $posted_token)) {
    seasonSettingsFail('The form expired. Reload the page and try again.');
}

$allowed_seasons = ['off', 'christmas', 'new_year', 'avurudu', 'deepawali'];
$active_season = isset($_POST['active_season']) && is_string($_POST['active_season']) ? $_POST['active_season'] : 'off';
if (!in_array($active_season, $allowed_seasons, true)) {
    seasonSettingsFail('Choose a supported season.');
}

$animation_enabled = isset($_POST['animation_enabled']) ? 1 : 0;
$popup_enabled = isset($_POST['popup_enabled']) && $_POST['popup_enabled'] === '1' ? 1 : 0;
$popup_title = trim((string)($_POST['popup_title'] ?? ''));
$popup_message = trim((string)($_POST['popup_message'] ?? ''));
$popup_button_text = trim((string)($_POST['popup_button_text'] ?? ''));
$popup_button_url = trim((string)($_POST['popup_button_url'] ?? ''));
$popup_delay = filter_input(INPUT_POST, 'popup_delay', FILTER_VALIDATE_INT);
$popup_delay = in_array($popup_delay, [0, 1200, 3000, 5000], true) ? $popup_delay : 1200;
$popup_frequency = isset($_POST['popup_frequency']) && is_string($_POST['popup_frequency']) ? $_POST['popup_frequency'] : 'session';

if (strlen($popup_title) > 160 || strlen($popup_message) > 4500 || strlen($popup_button_text) > 60 || strlen($popup_button_url) > 500) {
    seasonSettingsFail('One of the banner fields is longer than allowed.');
}
if (!seasonSettingsSafeUrl($popup_button_url)) {
    seasonSettingsFail('Use an HTTPS link or a site-relative path for the banner button.');
}
if (!in_array($popup_frequency, ['session', 'once', 'always'], true)) {
    $popup_frequency = 'session';
}
if ($popup_enabled && $popup_title === '' && $popup_message === '') {
    seasonSettingsFail('Add a title or a message before showing the popup.');
}

$settings_query = $con->query('SELECT popup_image FROM site_seasonal_settings WHERE id = 1 LIMIT 1');
if (!$settings_query) {
    seasonSettingsFail('Seasonal settings table is not ready. Open this page again or apply the migration.');
}
$existing_settings = $settings_query->fetch_assoc() ?: [];
$existing_image = isset($existing_settings['popup_image']) ? (string)$existing_settings['popup_image'] : '';
$popup_image = $existing_image;
$uploaded_image_path = '';
$remove_image = isset($_POST['remove_popup_image']) && $_POST['remove_popup_image'] === '1';
$upload = $_FILES['popup_image'] ?? null;

if (is_array($upload) && (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ((int)$upload['error'] !== UPLOAD_ERR_OK) {
        seasonSettingsFail('The banner image could not be uploaded. Try a smaller image.');
    }
    if ((int)$upload['size'] > 4 * 1024 * 1024 || !is_uploaded_file($upload['tmp_name'])) {
        seasonSettingsFail('The banner image must be 4 MB or smaller.');
    }
    $file_info = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $file_info->file($upload['tmp_name']);
    $allowed_image_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed_image_types[$mime_type])) {
        seasonSettingsFail('Use a JPG, PNG or WebP banner image.');
    }
    $upload_directory = __DIR__ . '/../uploads/seasonal';
    if (!is_dir($upload_directory) && !mkdir($upload_directory, 0755, true) && !is_dir($upload_directory)) {
        seasonSettingsFail('The banner upload folder could not be created.');
    }
    $new_image_name = 'banner_' . bin2hex(random_bytes(12)) . '.' . $allowed_image_types[$mime_type];
    $uploaded_image_path = $upload_directory . DIRECTORY_SEPARATOR . $new_image_name;
    if (!move_uploaded_file($upload['tmp_name'], $uploaded_image_path)) {
        seasonSettingsFail('The banner image could not be saved.');
    }
    $popup_image = $new_image_name;
    $remove_image = false;
} elseif ($remove_image) {
    $popup_image = null;
}

$save = $con->prepare("INSERT INTO site_seasonal_settings (id, active_season, animation_enabled, popup_enabled, popup_title, popup_message, popup_button_text, popup_button_url, popup_image, popup_delay, popup_frequency)
    VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE active_season = VALUES(active_season), animation_enabled = VALUES(animation_enabled), popup_enabled = VALUES(popup_enabled), popup_title = VALUES(popup_title), popup_message = VALUES(popup_message), popup_button_text = VALUES(popup_button_text), popup_button_url = VALUES(popup_button_url), popup_image = VALUES(popup_image), popup_delay = VALUES(popup_delay), popup_frequency = VALUES(popup_frequency)");
if (!$save) {
    if ($uploaded_image_path !== '' && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    seasonSettingsFail('Could not prepare the settings update.');
}
$save->bind_param('siisssssis', $active_season, $animation_enabled, $popup_enabled, $popup_title, $popup_message, $popup_button_text, $popup_button_url, $popup_image, $popup_delay, $popup_frequency);
$saved = $save->execute();
$save->close();

if (!$saved) {
    if ($uploaded_image_path !== '' && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    seasonSettingsFail('Could not save the settings. Please try again.');
}

if (($remove_image || $uploaded_image_path !== '') && $existing_image !== '') {
    $old_image_path = __DIR__ . '/../uploads/seasonal/' . basename(str_replace('\\', '/', $existing_image));
    if (is_file($old_image_path)) {
        @unlink($old_image_path);
    }
}

$_SESSION['season_settings_notice'] = 'Settings saved. Seasonal effects and popup changes are live.';
seasonSettingsRedirect();
