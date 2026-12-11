<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$PAGE_TITLE = 'Success Stories';
$PAGE_DESC  = 'Feedback and success stories from teachers and teacher educators who joined SACTD programmes.';
$ACTIVE     = 'stories';
$PAGE_HEAD  = page_banner(
    'Success Stories',
    'Feedback and experiences shared by teachers and teacher educators who joined SACTD programmes.',
    [['Home', url('index.php')], ['Success Stories', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="voice-grid">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <figure class="voice-card">
                    <div class="voice-stars" aria-label="Rated <?= (int) $t['stars'] ?> out of 5"><?= str_repeat('★', (int) $t['stars']) ?></div>
                    <blockquote>&ldquo;<?= e($t['quote']) ?>&rdquo;</blockquote>
                    <figcaption><?= e($t['name']) ?><small><?= e($t['meta']) ?></small></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:34px;">
            <button class="btn btn-outline" type="button" data-feedback-open>Submit your feedback</button>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Ready to start your programme?</h2>
                <p>Apply online for upcoming intakes or download the SACTD prospectus.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-light" href="<?= e(url('pages/apply.php')) ?>">Apply online</a>
                <a class="btn btn-ghost" href="<?= e(PROSPECTUS_URL) ?>" target="_blank" rel="noopener">Download prospectus</a>
            </div>
        </div>
    </div>
</section>

<?php
$SHOW_FEEDBACK = true;
include __DIR__ . '/../includes/footer.php';
