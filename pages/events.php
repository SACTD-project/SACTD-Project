<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$allEvents = $EVENTS;
usort($allEvents, fn($a, $b) => strcmp((string) $b['date'], (string) $a['date']));

$PAGE_TITLE = 'Events';
$PAGE_DESC  = 'Seminars, workshops, ceremonies and partnerships from SACTD and its regional network.';
$ACTIVE     = 'events';
$PAGE_HEAD  = page_banner(
    'Events &amp; Activities',
    'Seminars, workshops, ceremonies and partnerships from across the SACTD network.',
    [['Home', url('index.php')], ['Events', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="event-grid">
            <?php foreach ($allEvents as $event): ?>
                <article class="event-card">
                    <div class="event-thumb">
                        <img src="<?= e($event['image']) ?>" alt="<?= e(strip_tags($event['title'])) ?>" loading="lazy">
                    </div>
                    <div class="event-body">
                        <span class="event-date"><?= !empty($event['date']) ? e(nice_date($event['date'])) : 'Date not provided' ?> &nbsp;&middot;&nbsp; <?= e($event['place']) ?></span>
                        <h3><?= $event['title'] ?></h3>
                        <p><?= e(excerpt(strip_tags($event['excerpt']), 150)) ?></p>
                        <a class="link" style="font-weight:600;margin-top:auto;" href="<?= e(url('pages/event.php?id=' . urlencode($event['id']))) ?>">Read more &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
