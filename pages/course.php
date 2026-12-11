<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$no     = isset($_GET['no']) ? trim((string) $_GET['no']) : '';
$course = $no !== '' ? find_course($no) : null;

if (!$course) {
    $PAGE_TITLE = 'Programme not found';
    $ACTIVE     = 'courses';
    $PAGE_HEAD  = page_banner('Programme not found', '', [['Home', url('index.php')], ['Programmes', url('pages/courses.php')], ['Not found', null]]);
    include __DIR__ . '/../includes/header.php';
    echo '<section class="section"><div class="container"><div class="notice notice-err">The requested programme could not be found. <a href="' . e(url('pages/courses.php')) . '">Browse all programmes</a>.</div></div></section>';
    include __DIR__ . '/../includes/footer.php';
    return;
}

$PAGE_TITLE = strip_tags($course['title']);
$PAGE_DESC  = $course['summary'];
$ACTIVE     = 'courses';
$PAGE_HEAD  = page_banner(
    $course['title'],
    strip_tags(department_name($course['dept'])) . ' &middot; ' . e($course['level']) . ' &middot; ' . e($course['duration']),
    [['Home', url('index.php')], ['Programmes', url('pages/courses.php')], [strip_tags($course['title']), null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div class="prose">
                <div class="detail-hero">
                    <img src="<?= e($course['image']) ?>" alt="<?= e(strip_tags($course['title'])) ?>">
                </div>

                <h2>Programme overview</h2>
                <p><?= $course['overview'] ?></p>

                <h2>What you will learn</h2>
                <ul class="detail-list">
                    <?php foreach ($course['objectives'] as $objective): ?>
                        <li><?= e($objective) ?></li>
                    <?php endforeach; ?>
                </ul>

                <h2>Modules</h2>
                <ul class="detail-list">
                    <?php foreach ($course['modules'] as $module): ?>
                        <li><?= e($module) ?></li>
                    <?php endforeach; ?>
                </ul>

                <h2>Entry requirements</h2>
                <ul class="detail-list">
                    <?php foreach ($course['entry'] as $requirement): ?>
                        <li><?= e($requirement) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside>
                <div class="side-card">
                    <h3 style="margin-top:0;">At a glance</h3>
                    <div class="fact-row"><span>Programme code</span><span><?= e($course['no']) ?></span></div>
                    <div class="fact-row"><span>Level</span><span><?= e($course['level']) ?></span></div>
                    <div class="fact-row"><span>Department</span><span><?= strip_tags(department_name($course['dept'])) ?></span></div>
                    <div class="fact-row"><span>Mode</span><span><?= e($course['modes']) ?></span></div>
                    <div class="fact-row"><span>Duration</span><span><?= e($course['duration']) ?></span></div>
                    <div style="display:grid;gap:10px;margin-top:20px;">
                        <a class="btn btn-primary btn-block" href="<?= e(url('pages/apply.php?course=' . urlencode($course['no']))) ?>">Apply for this programme</a>
                        <a class="btn btn-outline btn-block" href="<?= e(PROSPECTUS_URL) ?>" target="_blank" rel="noopener">Download prospectus</a>
                    </div>
                </div>

                <div class="side-card" style="margin-top:20px;">
                    <h3 style="margin-top:0;">Need help?</h3>
                    <p style="color:var(--muted);font-size:.92rem;">Talk to our admissions team about this programme.</p>
                    <div class="fact-row"><span>Call</span><span><?= e(SITE_PHONE) ?></span></div>
                    <div class="fact-row"><span>Email</span><span><?= e(SITE_EMAIL) ?></span></div>
                </div>
            </aside>
        </div>

        <p style="margin-top:36px;"><a href="<?= e(url('pages/courses.php')) ?>">&larr; Back to all programmes</a></p>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
