<?php
/**
 * SACTD Website - Global configuration & helpers
 * South Asian Centre for Teacher Development (UNESCO Category 2 Centre)
 *
 * All site-wide content values are loaded from the database (site_settings table)
 * so they can be edited via the admin panel. Hardcoded defaults are used only
 * as fallbacks when the database is unavailable.
 */

// Prevent direct include duplicates
if (!defined('SACTD_BOOTSTRAPPED')) {
    define('SACTD_BOOTSTRAPPED', true);
}

// ------------------------------------------------------------------
// Load database connection
// ------------------------------------------------------------------
require_once __DIR__ . '/../include/connection.php';

// ------------------------------------------------------------------
// Site settings from database (configurable via admin panel)
// ------------------------------------------------------------------
$SACTD_SETTINGS = [];

// Default values (used if database is unavailable or row missing)
$defaults = [
    'site_name'       => 'South Asian Centre for Teacher Development',
    'site_short'      => 'SACTD',
    'site_tagline'    => 'UNESCO Category 2 Centre · Meepe, Sri Lanka',
    'site_sub'        => 'Educational Research Center – UNESCO Category 2',
    'site_phone'      => '+94 11 760 1357',
    'site_phone_raw'  => '+94117601357',
    'site_email'      => 'info@sactd.edu.lk',
    'site_fb'         => 'https://www.facebook.com/sactd.lk',
    'site_facebook'   => 'https://www.facebook.com/sactd.lk',
    'site_x'          => 'https://x.com/SACTD_LK',
    'site_youtube'    => 'https://www.youtube.com/@southasiancentreforteacherdeve',
    'site_instagram'  => 'https://www.instagram.com/sactd_lk/?hl=en',
    'site_linkedin'   => 'https://www.linkedin.com/in/south-asian-centre-for-teacher-development-245248331/',
    'site_address'    => 'South Asian Centre for Teacher Development, Meepe, Padukka, Sri Lanka',
    'site_map'        => 'https://www.google.com/maps?q=Meepe,Padukka,Sri+Lanka',
    'prospectus_url'  => 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf',
    'site_logo'       => 'assets/img/logo.png',
    'site_favicon'    => 'images/favicon.png',
    'opening_hours'   => 'Monday to Friday: 8.30 am – 4.30 pm',
];

if (isset($con) && !$con->connect_error) {
    $stmt_settings = $con->prepare("SELECT * FROM site_settings WHERE id = ? LIMIT 1");
    if ($stmt_settings) {
        $stmt_settings->bind_param("i", $id_setting);
        $id_setting = 1;
        $stmt_settings->execute();
        $settings_result = $stmt_settings->get_result();
        if ($settings_result && $settings_result->num_rows > 0) {
            $SACTD_SETTINGS = $settings_result->fetch_assoc();
        }
        $stmt_settings->close();
    }
}

// Merge defaults with database values (database wins)
$SACTD_SETTINGS = array_merge($defaults, $SACTD_SETTINGS);

// Expose as both constants and global variables for full compatibility
$SITE_NAME      = $SACTD_SETTINGS['site_name'];
$SITE_SHORT     = $SACTD_SETTINGS['site_short'];
$SITE_TAGLINE   = $SACTD_SETTINGS['site_tagline'];
$SITE_SUB       = $SACTD_SETTINGS['site_sub'];
$SITE_PHONE      = $SACTD_SETTINGS['site_phone'];
$SITE_PHONE_RAW  = $SACTD_SETTINGS['site_phone_raw'];
$SITE_EMAIL      = $SACTD_SETTINGS['site_email'];
$SITE_FB         = $SACTD_SETTINGS['site_fb'];
$SITE_FACEBOOK   = $SACTD_SETTINGS['site_facebook'];
$SITE_X          = $SACTD_SETTINGS['site_x'];
$SITE_YOUTUBE    = $SACTD_SETTINGS['site_youtube'];
$SITE_INSTAGRAM  = $SACTD_SETTINGS['site_instagram'];
$SITE_LINKEDIN   = $SACTD_SETTINGS['site_linkedin'];
$SITE_ADDRESS    = $SACTD_SETTINGS['site_address'];
$SITE_MAP        = $SACTD_SETTINGS['site_map'];
$PROSPECTUS_URL  = $SACTD_SETTINGS['prospectus_url'];
$SITE_LOGO_URL   = $SACTD_SETTINGS['site_logo'];
$SITE_FAVICON    = $SACTD_SETTINGS['site_favicon'];
$OPENING_HOURS   = $SACTD_SETTINGS['opening_hours'];

if (!defined('SITE_NAME'))       define('SITE_NAME', $SITE_NAME);
if (!defined('SITE_SHORT'))      define('SITE_SHORT', $SITE_SHORT);
if (!defined('SITE_TAGLINE'))    define('SITE_TAGLINE', $SITE_TAGLINE);
if (!defined('SITE_SUB'))        define('SITE_SUB', $SITE_SUB);
if (!defined('SITE_PHONE'))      define('SITE_PHONE', $SITE_PHONE);
if (!defined('SITE_PHONE_RAW'))  define('SITE_PHONE_RAW', $SITE_PHONE_RAW);
if (!defined('SITE_EMAIL'))      define('SITE_EMAIL', $SITE_EMAIL);
if (!defined('SITE_FB'))         define('SITE_FB', $SITE_FB);
if (!defined('SITE_FACEBOOK'))   define('SITE_FACEBOOK', $SITE_FACEBOOK);
if (!defined('SITE_X'))          define('SITE_X', $SITE_X);
if (!defined('SITE_YOUTUBE'))    define('SITE_YOUTUBE', $SITE_YOUTUBE);
if (!defined('SITE_INSTAGRAM'))  define('SITE_INSTAGRAM', $SITE_INSTAGRAM);
if (!defined('SITE_LINKEDIN'))   define('SITE_LINKEDIN', $SITE_LINKEDIN);
if (!defined('SITE_ADDRESS'))    define('SITE_ADDRESS', $SITE_ADDRESS);
if (!defined('SITE_MAP'))        define('SITE_MAP', $SITE_MAP);
if (!defined('PROSPECTUS_URL'))  define('PROSPECTUS_URL', $PROSPECTUS_URL);
if (!defined('SITE_LOGO_URL'))   define('SITE_LOGO_URL', $SITE_LOGO_URL);
if (!defined('SITE_FAVICON'))    define('SITE_FAVICON', $SITE_FAVICON);
if (!defined('OPENING_HOURS'))   define('OPENING_HOURS', $OPENING_HOURS);

/* ------------------------------------------------------------------
 |  Branding assets
 * ------------------------------------------------------------------ */
/* SITE_LOGO is defined below, after the asset() helper is declared. */

/**
 * Normalise an internal link so the same file works from the site root
 * ("index.php") *and* from inside the "pages/" folder.
 *
 * @param string $path path relative to the site root, e.g. "pages/courses.php"
 */
function url(string $path = ''): string
{
    $base = defined('SACTD_BASE') ? SACTD_BASE : '';
    return $base . ltrim($path, '/');
}

/** Escape output for HTML context. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Generate a CSRF token for the current session. */
function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verify a submitted CSRF token. Returns true if valid. */
function csrf_verify(?string $token): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $expected = $_SESSION['csrf_token'] ?? '';
    if (empty($expected) || empty($token)) {
        return false;
    }
    return hash_equals($expected, $token);
}

/** Return an asset path relative to the site root. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/* Site logo - downloaded from sactd.edu.lk and served locally. */
if (!defined('SITE_LOGO')) {
    define('SITE_LOGO', asset('img/logo.png'));
}

/** Format a Y-m-d date to a friendly "01 Dec 2026" string. */
function nice_date(string $date): string
{
    $ts = strtotime($date);
    return $ts ? date('d M Y', $ts) : $date;
}

/**
 * Build the inner-page banner markup.
 *
 * @param string $title    page heading
 * @param string $sub      short supporting line (optional)
 * @param array  $crumbs   list of [label, href] pairs, last item is current page
 */
function page_banner(string $title, string $sub = '', array $crumbs = []): string
{
    $html = '<section class="page-head"><div class="container">';
    if ($crumbs) {
        $html .= '<p class="crumbs">';
        $parts = [];
        foreach ($crumbs as $i => $crumb) {
            if (isset($crumb[1]) && $crumb[1] !== null) {
                $parts[] = '<a href="' . e($crumb[1]) . '">' . e($crumb[0]) . '</a>';
            } else {
                $parts[] = e($crumb[0]);
            }
        }
        $html .= implode(' &nbsp;/&nbsp; ', $parts);
        $html .= '</p>';
    }
    $html .= '<h1>' . e($title) . '</h1>';
    if ($sub !== '') {
        $html .= '<p style="margin:0;max-width:70ch;color:rgba(255,255,255,.85);">' . $sub . '</p>';
    }
    return $html . '</div></section>';
}

/** Rough reading time / excerpt helper for long paragraphs. */
function excerpt(string $text, int $length = 140): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length - 1) . '…';
}

/**
 * Persist a form submission to a JSON-lines file under /storage.
 * Keeps submissions even when e-mail is not configured on the host.
 */
function save_submission(string $type, array $data): bool
{
    $dir = dirname(__DIR__) . '/storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
        @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
    }
    if (!is_dir($dir) || !is_writable($dir)) {
        return false;
    }
    $record = array_merge(
        ['type' => $type, 'at' => date('c'), 'ip' => $_SERVER['REMOTE_ADDR'] ?? ''],
        $data
    );
    return @file_put_contents($dir . '/' . $type . '.jsonl', json_encode($record) . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

/** Trim and strip control characters from a posted string. */
function clean(string $value, int $max = 500): string
{
    $value = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value));
    return mb_substr($value, 0, $max);
}

// ------------------------------------------------------------------
// Database-driven content loaders (replaces hardcoded arrays in data.php)
// ------------------------------------------------------------------

/**
 * Fetch all active departments from the database.
 * @return array
 */
function get_departments(): array
{
    global $con;
    $departments = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM departments WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $departments[$row['slug']] = $row;
            }
        }
    }
    return $departments;
}

/**
 * Fetch all active stats from the database.
 * @return array
 */
function get_stats(): array
{
    global $con;
    $stats = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM site_stats WHERE is_active = 1 ORDER BY sort_order ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $stats[] = $row;
            }
        }
    }
    return $stats;
}

/**
 * Fetch all active countries from the database.
 * @return array
 */
function get_countries(): array
{
    global $con;
    $countries = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT name FROM site_countries WHERE is_active = 1 ORDER BY sort_order ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $countries[] = $row['name'];
            }
        }
    }
    return $countries;
}

/**
 * Fetch all active testimonials from the database.
 * @return array
 */
function get_testimonials(): array
{
    global $con;
    $testimonials = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $testimonials[] = $row;
            }
        }
    }
    return $testimonials;
}

/**
 * Fetch all active hero slides from the database.
 * @return array
 */
function get_hero_slides(): array
{
    global $con;
    $slides = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $img = ltrim((string) $row['image'], '/');
                if (strpos($img, 'assets/') === 0) {
                    $img = substr($img, 7);
                }
                $slides[] = [
                    'image' => asset($img),
                    'tag'   => $row['tag'],
                    'title' => $row['title'],
                    'text'  => $row['text'],
                ];
            }
        }
    }
    return $slides;
}

/**
 * Fetch all active downloads from the database.
 * @return array
 */
function get_downloads(): array
{
    global $con;
    $downloads = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM site_downloads WHERE is_active = 1 ORDER BY sort_order ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $downloads[] = [
                    'title' => $row['title'],
                    'file'  => $row['file_url'],
                    'type'  => $row['type'],
                ];
            }
        }
    }
    return $downloads;
}

/**
 * Get the site logo path.
 */
function get_site_logo(): string
{
    return SITE_LOGO;
}

/**
 * Fetch all active projects from the database.
 * @return array
 */
function get_projects(): array
{
    global $con;
    $projects = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $projects[] = $row;
            }
        }
    }
    return $projects;
}

/**
 * Fetch a site page by slug.
 * @return array|null
 */
function get_page(string $slug): ?array
{
    global $con;
    if (isset($con) && !$con->connect_error) {
        $stmt = $con->prepare("SELECT * FROM site_pages WHERE slug = ? AND is_active = 1 LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $slug);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result ? $result->fetch_assoc() : null;
            $stmt->close();
            return $row;
        }
    }
    return null;
}

/**
 * Save a contact inquiry to the database.
 * @return bool
 */
function save_contact_inquiry(array $data): bool
{
    global $con;
    if (!isset($con) || $con->connect_error) {
        return false;
    }
    $stmt = $con->prepare(
        "INSERT INTO contact_inquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param(
        "sssss",
        $data['name'] ?? '',
        $data['email'] ?? '',
        $data['phone'] ?? '',
        $data['subject'] ?? '',
        $data['message'] ?? ''
    );
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

/**
 * Fetch all unread contact inquiries.
 * @return array
 */
function get_contact_inquiries(bool $unread_only = false): array
{
    global $con;
    $inquiries = [];
    if (isset($con) && !$con->connect_error) {
        $sql = "SELECT * FROM contact_inquiries";
        if ($unread_only) {
            $sql .= " WHERE is_read = 0";
        }
        $sql .= " ORDER BY created_at DESC";
        $result = $con->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $inquiries[] = $row;
            }
        }
    }
    return $inquiries;
}

require_once __DIR__ . '/data.php';
