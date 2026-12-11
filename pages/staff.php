<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$PAGE_TITLE = 'Our Team';
$PAGE_DESC  = 'Meet the leadership and staff of the South Asian Centre for Teacher Development (SACTD).';
$ACTIVE     = 'staff';
$PAGE_HEAD  = page_banner(
    'Our Team',
    'The leadership and staff guiding SACTD&rsquo;s academic, administrative, international and digital work.',
    [['Home', url('index.php')], ['Our Team', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Leadership &amp; Staff</span>
                <h2>Institute administration</h2>
                <p>Senior staff overseeing training, research and operations at SACTD.</p>
            </div>
        </div>
        <div class="staff-grid">
            <?php foreach ($STAFF as $person): ?>
                <article class="staff-card<?= !empty($person['lead']) ? ' lead' : '' ?>">
                    <div class="staff-photo"><img src="<?= e($person['image']) ?>" alt="<?= e($person['name']) ?>" loading="lazy"></div>
                    <div class="staff-body">
                        <p class="staff-role"><?= e($person['role']) ?></p>
                        <h3><?= e($person['name']) ?></h3>
                        <p><?= $person['bio'] ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Work with us</h2>
                <p>Interested in collaborating, teaching, or joining SACTD? Get in touch with our team.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-light" href="<?= e(url('pages/contact.php')) ?>">Contact us</a>
            </div>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
