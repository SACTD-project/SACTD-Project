<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

/* Optional deep-link: ?dept=slug  ?q=text */
$activeDept = isset($_GET['dept']) && isset($DEPARTMENTS[$_GET['dept']]) ? $_GET['dept'] : '';
$activeQ    = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

/* Unique levels for the filter dropdown */
$levels = [];
foreach ($COURSES as $c) {
    $levels[$c['level']] = true;
}
$levels = array_keys($levels);
sort($levels);

$PAGE_TITLE = $activeDept ? strip_tags($DEPARTMENTS[$activeDept]['name']) . ' Programmes' : 'Programmes';
$PAGE_DESC  = 'Browse teacher professional development programmes offered by SACTD across inclusive education, digital learning, pedagogy, leadership, health and research.';
$ACTIVE     = 'courses';
$PAGE_HEAD  = page_banner(
    $activeDept ? strip_tags($DEPARTMENTS[$activeDept]['name']) : 'Programmes &amp; Courses',
    $activeDept ? strip_tags($DEPARTMENTS[$activeDept]['blurb']) : 'Explore SACTD teacher development programmes. Filter by search, department or level.',
    [['Home', url('index.php')], ['Programmes', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <form class="filter-bar" data-course-filter onsubmit="return false;">
            <input class="grow" type="search" data-filter-search placeholder="Search programmes, codes or keywords&hellip;" value="<?= e($activeQ) ?>" aria-label="Search programmes">
            <select data-filter-dept aria-label="Filter by department">
                <option value="">All departments</option>
                <?php foreach ($DEPARTMENTS as $slug => $dept): ?>
                    <option value="<?= e($slug) ?>"<?= $slug === $activeDept ? ' selected' : '' ?>><?= $dept['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <select data-filter-level aria-label="Filter by level">
                <option value="">All levels</option>
                <?php foreach ($levels as $level): ?>
                    <option value="<?= e($level) ?>"><?= e($level) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="result-count" data-result-count></span>
        </form>

        <div class="card-grid">
            <?php foreach ($COURSES as $course):
                $haystack = strtolower(strip_tags($course['title'] . ' ' . $course['no'] . ' ' . $course['summary'] . ' ' . department_name($course['dept'])));
            ?>
                <article class="course-card" data-course-item
                    data-dept="<?= e($course['dept']) ?>"
                    data-level="<?= e($course['level']) ?>"
                    data-search="<?= e($haystack) ?>">
                    <div class="course-thumb">
                        <img src="<?= e($course['image']) ?>" alt="<?= e(strip_tags($course['title'])) ?>" loading="lazy">
                        <span class="badge"><?= e($course['level']) ?></span>
                    </div>
                    <div class="course-body">
                        <div class="course-meta">
                            <span><?= e(department_name($course['dept'])) ?></span><span>&middot;</span><span><?= e($course['duration']) ?></span>
                        </div>
                        <h3><?= $course['title'] ?></h3>
                        <p style="color:var(--muted);font-size:.9rem;"><?= e(excerpt($course['summary'], 120)) ?></p>
                        <a class="link" href="<?= e(url('pages/course.php?no=' . urlencode($course['no']))) ?>">View programme details &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty" data-empty style="display:none;">
            <h3>No programmes found</h3>
            <p>Try a different keyword or clear the filters.</p>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
