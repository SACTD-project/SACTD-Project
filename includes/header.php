<?php
/**
 * Shared site header.
 * Pages should set the following before including this file:
 *   $PAGE_TITLE  (string)  e.g. "Courses"
 *   $PAGE_DESC   (string)  meta description
 *   $ACTIVE      (string)  one of: home|about|courses|events|staff|stories|contact
 *   $PAGE_HEAD   (string)  optional inner-page banner HTML (already escaped)
 */
require_once __DIR__ . '/config.php';

$PAGE_TITLE = $PAGE_TITLE ?? SITE_NAME;
$PAGE_DESC  = $PAGE_DESC ?? 'SACTD - ' . strip_tags(SITE_TAGLINE) . '. Transforming teacher education across South Asia.';
$ACTIVE     = $ACTIVE ?? '';
$PAGE_HEAD  = $PAGE_HEAD ?? '';

if (!function_exists('nav_active')) {
    function nav_active(string $key, string $active): string
    {
        return $key === $active ? ' class="active"' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Suppress the Referer header so externally hosted images (which use hotlink
         protection) load instead of returning HTTP 403. -->
    <meta name="referrer" content="no-referrer">
    <title><?= e($PAGE_TITLE) ?> | <?= e(SITE_SHORT) ?></title>
    <meta name="description" content="<?= e($PAGE_DESC) ?>">
    <link rel="icon" href="<?= e(SITE_FAVICON ?: SITE_LOGO) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <script>try{var t=localStorage.getItem('sactd-theme');if(t!=='dark'&&t!=='light'){t=(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light';}document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>
</head>
<body>

<div class="utility-bar">
    <div class="utility-inner">
        <span><?= SITE_NAME ?> &middot; <span><?= e(SITE_ADDRESS) ?></span></span>
        <div class="utility-links">
            <a href="<?= e(url('pages/contact.php')) ?>">Contact</a>
            <a href="<?= e(url('pages/events.php')) ?>">Events</a>
            <a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="nav-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="<?= e(SITE_SHORT) ?> home">
            <img src="<?= e(SITE_LOGO) ?>" alt="<?= e(SITE_SHORT) ?> logo">
            <span class="brand-text">
                <strong><?= e(SITE_SHORT) ?></strong>
                <span>South Asian Centre for Teacher Development</span>
            </span>
        </a>

        <button class="theme-switch theme-switch-mobile" type="button" data-theme-toggle aria-pressed="false" aria-label="Toggle dark mode">
            <span class="thumb" aria-hidden="true"></span>
        </button>

        <button class="nav-toggle" type="button" data-nav-toggle aria-controls="primary-menu" aria-expanded="false" aria-label="Toggle navigation">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>

        <nav aria-label="Primary">
            <ul class="nav-menu" id="primary-menu">
                <li><a<?= nav_active('home', $ACTIVE) ?> href="<?= e(url('index.php')) ?>">Home</a></li>
                <li><a<?= nav_active('about', $ACTIVE) ?> href="<?= e(url('pages/about.php')) ?>">About</a></li>
                <li class="dropdown">
                    <details>
                        <summary>Courses
                            <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <ul class="dropdown-panel">
                            <?php foreach ($DEPARTMENTS as $slug => $dept): ?>
                                <li><a href="<?= e(url('pages/courses.php?dept=' . $slug)) ?>"><?= $dept['name'] ?></a></li>
                            <?php endforeach; ?>
                            <li class="all-link"><a href="<?= e(url('pages/courses.php')) ?>">View all programmes &rarr;</a></li>
                        </ul>
                    </details>
                </li>
                <li><a<?= nav_active('events', $ACTIVE) ?> href="<?= e(url('pages/events.php')) ?>">Events</a></li>
                <li><a<?= nav_active('staff', $ACTIVE) ?> href="<?= e(url('pages/staff.php')) ?>">Our Team</a></li>
                <li><a<?= nav_active('stories', $ACTIVE) ?> href="<?= e(url('pages/stories.php')) ?>">Success Stories</a></li>
                <li><a<?= nav_active('contact', $ACTIVE) ?> href="<?= e(url('pages/contact.php')) ?>">Contact</a></li>
                <li>
                    <button class="theme-switch" type="button" data-theme-toggle aria-pressed="false" aria-label="Toggle dark mode">
                        <span class="thumb" aria-hidden="true"></span>
                    </button>
                </li>
                <li><a class="btn btn-primary" href="<?= e(url('pages/apply.php')) ?>">Apply Now</a></li>
            </ul>
        </nav>
    </div>
</header>

<?= $PAGE_HEAD ?>
<main id="main-content">
