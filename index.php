<?php
define('SACTD_BASE', '');
require_once __DIR__ . '/includes/config.php';

$PAGE_TITLE = 'Home';
$PAGE_DESC  = 'SACTD is a UNESCO Category 2 Centre in Meepe, Sri Lanka, transforming teacher education across South Asia through training, research and regional partnerships.';
$ACTIVE     = 'home';

/* Hero carousel slides (database-driven, configurable via admin panel) */
$HERO = get_hero_slides();

include __DIR__ . '/includes/header.php';
?>

<!-- ===================== Hero ===================== -->
<section class="hero" data-carousel aria-roledescription="carousel" aria-label="Featured highlights">
    <div class="hero-slides">
        <?php foreach ($HERO as $i => $slide): ?>
            <div class="hero-slide<?= $i === 0 ? ' active' : '' ?>" data-slide aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                <img src="<?= e($slide['image']) ?>" alt="<?= e(strip_tags($slide['title'])) ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
                <div class="hero-scrim"></div>
                <div class="hero-copy">
                    <div class="hero-copy-inner">
                        <span class="hero-tag"><?= $slide['tag'] ?></span>
                        <h1><?= $slide['title'] ?></h1>
                        <p><?= $slide['text'] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-arrows">
        <button class="hero-arrow" type="button" data-prev aria-label="Previous slide">&#8249;</button>
        <button class="hero-arrow" type="button" data-next aria-label="Next slide">&#8250;</button>
    </div>
    <div class="hero-dots">
        <?php foreach ($HERO as $i => $slide): ?>
            <button type="button" data-dot class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Go to slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===================== Intro band ===================== -->
<section class="intro-band">
    <div class="container">
        <div>
            <h2>Transforming teacher education across South Asia</h2>
            <p>The South Asian Centre for Teacher Development (SACTD) is a UNESCO Category 2 Centre located in Meepe, Sri Lanka. Established through the partnership between UNESCO and the Government of Sri Lanka, SACTD works to promote inclusive, equitable and high-quality education for every learner.</p>
        </div>
        <div class="intro-facts">
            <?php foreach ($STATS as $stat): ?>
                <div class="intro-fact">
                    <strong><?= $stat['value'] ?></strong>
                    <span><?= $stat['label'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Course finder ===================== -->
<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="search-card">
            <div>
                <h2 style="margin-bottom:.3em;">Find a programme</h2>
                <p style="margin:0;color:var(--muted);">Search teacher development programmes by name, department or level.</p>
            </div>
            <form class="search-form" action="<?= e(url('pages/courses.php')) ?>" method="get">
                <input type="search" name="q" placeholder="Search programmes&hellip;" aria-label="Search programmes">
                <button class="btn btn-primary" type="submit">Search</button>
            </form>
        </div>
    </div>
</section>

<!-- ===================== Departments ===================== -->
<section class="section" style="padding-top:24px;">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Training Areas</span>
                <h2>Explore our departments</h2>
                <p>Select a teacher development area to view the available programmes.</p>
            </div>
            <a class="section-link" href="<?= e(url('pages/courses.php')) ?>">View all programmes &rarr;</a>
        </div>
        <div class="dept-grid">
            <?php foreach ($DEPARTMENTS as $slug => $dept): $count = count(courses_by_dept($slug)); ?>
                <a class="dept-card" href="<?= e(url('pages/courses.php?dept=' . $slug)) ?>">
                    <span class="dept-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </span>
                    <h3><?= $dept['name'] ?></h3>
                    <p><?= $dept['blurb'] ?></p>
                    <span class="dept-count"><?= $count ?> programme<?= $count === 1 ? '' : 's' ?> &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Featured courses ===================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Programmes</span>
                <h2>Featured programmes</h2>
                <p>Teacher professional development programmes currently offered by SACTD.</p>
            </div>
            <a class="section-link" href="<?= e(url('pages/courses.php')) ?>">Full catalogue &rarr;</a>
        </div>
        <div class="card-grid">
            <?php foreach (featured_courses(6) as $course): ?>
                <article class="course-card">
                    <div class="course-thumb">
                        <img src="<?= e($course['image']) ?>" alt="<?= e(strip_tags($course['title'])) ?>" loading="lazy">
                        <span class="badge"><?= e($course['level']) ?></span>
                    </div>
                    <div class="course-body">
                        <div class="course-meta">
                            <span><?= e($course['mode']) ?></span><span>&middot;</span><span><?= e($course['duration']) ?></span>
                        </div>
                        <h3><?= $course['title'] ?></h3>
                        <p style="color:var(--muted);font-size:.9rem;"><?= e(excerpt($course['summary'], 110)) ?></p>
                        <a class="link" href="<?= e(url('pages/course.php?no=' . urlencode($course['no']))) ?>">View programme details &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Events ===================== -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Latest</span>
                <h2>Recent events &amp; activities</h2>
                <p>Seminars, workshops and partnerships from across the region.</p>
            </div>
            <a class="section-link" href="<?= e(url('pages/events.php')) ?>">All events &rarr;</a>
        </div>
        <div class="event-grid">
            <?php foreach (recent_events(3) as $event): ?>
                <article class="event-card">
                    <div class="event-thumb">
                        <img src="<?= e($event['image']) ?>" alt="<?= e(strip_tags($event['title'])) ?>" loading="lazy">
                    </div>
                    <div class="event-body">
                        <span class="event-date"><?= !empty($event['date']) ? e(nice_date($event['date'])) : 'Date not provided' ?></span>
                        <h3><?= $event['title'] ?></h3>
                        <p><?= e(excerpt(strip_tags($event['excerpt']), 120)) ?></p>
                        <a class="link" style="font-weight:600;" href="<?= e(url('pages/event.php?id=' . urlencode($event['id']))) ?>">Read more &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Leadership ===================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Leadership</span>
                <h2>Institute administration</h2>
                <p>Senior staff guiding SACTD&rsquo;s academic, administrative and international work.</p>
            </div>
            <a class="section-link" href="<?= e(url('pages/staff.php')) ?>">Meet the full team &rarr;</a>
        </div>
        <div class="staff-grid">
            <?php $count = 0; foreach ($STAFF as $person): if (!$person['lead']) { continue; } if ($count++ >= 4) { break; } ?>
                <article class="staff-card lead">
                    <div class="staff-photo"><img src="<?= e($person['image']) ?>" alt="<?= e($person['name']) ?>" loading="lazy"></div>
                    <div class="staff-body">
                        <p class="staff-role"><?= e($person['role']) ?></p>
                        <h3><?= e($person['name']) ?></h3>
                        <p><?= e(excerpt(strip_tags($person['bio']), 110)) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Projects ===================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Featured Initiatives</span>
                <h2>Recent Projects &amp; Partnerships</h2>
                <p>Collaborations and programmes from across the SACTD network.</p>
            </div>
        </div>
        <div class="project-grid">
            <?php $PROJECTS = get_projects(); ?>
            <?php foreach ($PROJECTS as $p): ?>
            <article class="project-card">
                <div class="project-thumb">
                    <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                </div>
                <div class="project-body">
                    <span class="project-cats"><?= e($p['categories'] ?? '') ?></span>
                    <h3><?= e($p['title']) ?></h3>
                    <p><?= e(excerpt($p['excerpt'] ?? '', 100)) ?></p>
                    <?php if (!empty($p['link'])): ?>
                    <a class="link" href="<?= e($p['link']) ?>" target="_blank" rel="noopener">Read more &rarr;</a>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
            <?php if (empty($PROJECTS)): ?>
            <p style="text-align:center;color:var(--muted);">No projects available.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===================== Testimonials ===================== -->
<section class="section" id="feedback">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Voices</span>
                <h2>What participants say</h2>
                <p>Feedback from teachers and teacher educators who joined SACTD programmes.</p>
            </div>
            <a class="section-link" href="<?= e(url('pages/stories.php')) ?>">Success stories &rarr;</a>
        </div>
        <div class="voice-grid">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <figure class="voice-card">
                    <div class="voice-stars" aria-label="Rated <?= (int) $t['stars'] ?> out of 5"><?= str_repeat('★', (int) $t['stars']) ?></div>
                    <blockquote>&ldquo;<?= e($t['quote']) ?>&rdquo;</blockquote>
                    <figcaption><?= e($t['name']) ?><small><?= e($t['meta']) ?></small></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <p style="margin-top:26px;"><button class="btn btn-outline" type="button" data-feedback-open>Submit your feedback</button></p>
    </div>
</section>

<!-- ===================== Member countries ===================== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Membership</span>
                <h2>Member countries</h2>
                <p>SACTD works in collaboration with eight member countries that jointly contribute to regional educational growth.</p>
            </div>
        </div>
        <div class="chips">
            <?php foreach ($COUNTRIES as $country): ?>
                <span class="chip"><?= e($country) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Admissions CTA ===================== -->
<section class="section">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Admissions &amp; inquiries</h2>
                <p>Apply online for upcoming intakes or contact us for collaborations, research and partnership inquiries. Call <strong><?= e(SITE_PHONE) ?></strong> or write to <strong><?= e(SITE_EMAIL) ?></strong>.</p>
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
include __DIR__ . '/includes/footer.php';
