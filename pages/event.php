<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$id    = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$event = $id !== '' ? find_event($id) : null;

if (!$event) {
    $PAGE_TITLE = 'Event not found';
    $ACTIVE     = 'events';
    $PAGE_HEAD  = page_banner('Event not found', '', [['Home', url('index.php')], ['Events', url('pages/events.php')], ['Not found', null]]);
    include __DIR__ . '/../includes/header.php';
    echo '<section class="section"><div class="container"><div class="notice notice-err">The requested event could not be found. <a href="' . e(url('pages/events.php')) . '">See all events</a>.</div></div></section>';
    include __DIR__ . '/../includes/footer.php';
    return;
}

$PAGE_TITLE = strip_tags($event['title']);
$PAGE_DESC  = strip_tags($event['excerpt']);
$ACTIVE     = 'events';
$PAGE_HEAD  = page_banner(
    $event['title'],
    e(nice_date($event['date'])) . ' &middot; ' . e($event['place']),
    [['Home', url('index.php')], ['Events', url('pages/events.php')], [excerpt(strip_tags($event['title']), 40), null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <article class="article">
            <img class="cover" src="<?= e($event['image']) ?>" alt="<?= e(strip_tags($event['title'])) ?>">
            <p class="crumbs" style="color:var(--muted);"><?= e(nice_date($event['date'])) ?> &nbsp;&middot;&nbsp; <?= e($event['place']) ?></p>
            <div class="article-body">
                <?php foreach ($event['body'] as $paragraph): ?>
                    <p><?= $paragraph ?></p>
                <?php endforeach; ?>
            </div>

            <p style="margin-top:30px;"><a href="<?= e(url('pages/events.php')) ?>">&larr; Back to all events</a></p>
        </article>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
