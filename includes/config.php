<?php
/**
 * SACTD Website - Global configuration & helpers
 * South Asian Centre for Teacher Development (UNESCO Category 2 Centre)
 *
 * All site-wide content values are defined here so they can be edited in one place.
 */

// Prevent direct include duplicates
if (!defined('SACTD_BOOTSTRAPPED')) {
    define('SACTD_BOOTSTRAPPED', true);
}

/* ------------------------------------------------------------------
 |  Site identity
 * ------------------------------------------------------------------ */
const SITE_NAME    = 'South Asian Centre for Teacher Development';
const SITE_SHORT   = 'SACTD';
const SITE_TAGLINE = 'UNESCO Category 2 Centre &middot; Meepe, Sri Lanka';
const SITE_SUB     = 'Educational Research Center &ndash; UNESCO Category 2';

/* ------------------------------------------------------------------
 |  Contact details
 * ------------------------------------------------------------------ */
const SITE_PHONE   = '+94 11 760 1357';
const SITE_PHONE_RAW = '+94117601357';
const SITE_EMAIL   = 'info@sactd.edu.lk';
const SITE_FB      = 'https://www.facebook.com/sactd.lk';
const SITE_ADDRESS = 'Meepe, Sri Lanka';
const SITE_MAP     = 'https://www.google.com/maps?q=Meepe,Sri+Lanka';
const PROSPECTUS_URL = 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf';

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

/** Return an asset path relative to the site root. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/* Site logo - downloaded from sactd.edu.lk and served locally. */
define('SITE_LOGO', asset('img/logo.png'));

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

require_once __DIR__ . '/data.php';
