<?php
include_once('../include/header.php');

$home_courses = [];
$home_feedback = [];
$home_leaders = [];
$home_data_available = isset($con) && $con instanceof mysqli && !$con->connect_error;

if ($home_data_available) {
    $course_result = $con->query("SELECT course_no, course_name, nvq_level, course_type, course_duration FROM course WHERE status = 'active' ORDER BY nvq_level DESC, id ASC LIMIT 3");
    if ($course_result) {
        while ($course = $course_result->fetch_assoc()) {
            $home_courses[] = $course;
        }
    }

    $feedback_result = $con->query('SELECT user_name, feedback, rating FROM feedback WHERE approve = 1 ORDER BY id DESC LIMIT 3');
    if ($feedback_result) {
        while ($item = $feedback_result->fetch_assoc()) {
            $home_feedback[] = $item;
        }
    }

    $leaders_result = $con->query("SELECT s.id, s.first_name, s.last_name, s.position, s.profile_photo
        FROM staff s
        WHERE s.status = 'active'
          AND s.position IN ('Deputy Director', 'Assistant Director', 'Training Officer', 'Finance Officer', 'Testing Officer', 'Program Officer')
          AND s.id = (
              SELECT MIN(s2.id) FROM staff s2
              WHERE s2.status = 'active' AND s2.position = s.position
          )
        ORDER BY CASE s.position
          WHEN 'Deputy Director' THEN 1
          WHEN 'Assistant Director' THEN 2
          WHEN 'Training Officer' THEN 3
          WHEN 'Finance Officer' THEN 4
          WHEN 'Testing Officer' THEN 5
          WHEN 'Program Officer' THEN 6
          ELSE 7 END, service_id ASC
        LIMIT 4");
    if ($leaders_result) {
        while ($leader = $leaders_result->fetch_assoc()) {
            $home_leaders[] = $leader;
        }
    }
}

$home_categories = isset($categories_nav) && is_array($categories_nav) ? array_slice($categories_nav, 0, 6) : [];
$leader_role_descriptions = [
    'Deputy Director' => 'Provides leadership for the institute and supports the quality of training and student services.',
    'Assistant Director' => 'Supports the institute’s daily operations and helps coordinate training and student services.',
    'Training Officer' => 'Coordinates training programmes and supports instructors in delivering practical learning.',
    'Finance Officer' => 'Oversees financial administration and supports responsible management of institute resources.',
    'Testing Officer' => 'Coordinates assessments that measure trainees’ skills and vocational competencies.',
    'Program Officer' => 'Supports programme planning and the coordination of vocational training activities.',
];
?>

<main id="main-content" class="home-page">
    <?php
    $feedback_notices = [
        'success' => 'Thank you. Your feedback has been submitted for review.',
        'error' => 'Your feedback could not be submitted. Please try again.',
        'dberror' => 'The feedback service is temporarily unavailable.',
        'validation_failed' => 'Please enter your name, a rating and your feedback.',
    ];
    $feedback_status = isset($_GET['status']) ? (string)$_GET['status'] : '';
    if (isset($feedback_notices[$feedback_status])): ?>
        <div class="feedback-status" role="status"><?php echo htmlspecialchars($feedback_notices[$feedback_status], ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <section class="institution-hero" aria-labelledby="home-title">
        <div class="institution-hero-copy">
            <p class="section-kicker">National Vocational Training Institute · Baddegama</p>
            <h1 id="home-title">Learn skills.<br><span>Build your future.</span></h1>
            <p class="institution-hero-summary">Practical training for a confident career.</p>
            <div class="institution-hero-actions">
                <a class="home-button home-button-primary" href="all_course.php">Explore courses <span aria-hidden="true">→</span></a>
                <a class="institution-text-link" href="register.php">How to apply <span aria-hidden="true">→</span></a>
            </div>
            <div class="institution-hero-note"><span class="institution-note-mark" aria-hidden="true">NVTI</span><span>Vocational training for the next step in your career.</span></div>
        </div>
        <div class="institution-hero-art">
            <video class="institution-hero-video" src="https://res.cloudinary.com/dhxfrmepy/video/upload/v1759822024/1006_1_oponlw.mp4" poster="../images/image/about_main.png" autoplay muted loop playsinline preload="metadata" aria-hidden="true"></video>
            <img src="../images/image/about_main.png" alt="NVTI Baddegama training environment" fetchpriority="high">
            <div class="institution-image-caption"><span>Learn with purpose</span><span>NVTI Baddegama · Sri Lanka</span></div>
            <div class="institution-image-index" aria-hidden="true">01 <span> / 04</span></div>
        </div>
        <a class="hero-scroll-cue" href="#study-pathways"><span aria-hidden="true">↓</span> Find your path</a>
    </section>

    <section class="home-course-search-wrap" aria-labelledby="course-finder-title">
        <div class="home-course-search">
            <div class="home-course-search-copy">
                <p class="section-kicker">Course finder</p>
                <h2 id="course-finder-title">Find a course that fits your future</h2>
                <p>Search the current NVTI Baddegama course catalogue.</p>
            </div>
            <form class="home-course-search-form" action="all_course.php" method="get">
                <label class="sr-only" for="home-course-query">Search courses</label>
                <input id="home-course-query" type="search" name="q" maxlength="100" placeholder="Search by course name or type">
                <label class="sr-only" for="home-course-category">Choose a course area</label>
                <select id="home-course-category" name="category_id">
                    <option value="">All course areas</option>
                    <?php foreach ($home_categories as $category): ?>
                        <option value="<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Find courses <span aria-hidden="true">&#8594;</span></button>
            </form>
        </div>
    </section>

    <section id="study-pathways" class="pathway-section section-shell" aria-labelledby="pathway-title">
        <div class="section-heading-row">
            <div><p class="section-kicker">Start with an area of interest</p><h2 id="pathway-title">Explore study pathways</h2></div>
            <a class="section-heading-link" href="all_course.php">View all courses <span aria-hidden="true">↗</span></a>
        </div>
        <?php if ($home_categories): ?>
            <div class="pathway-grid">
                <?php foreach ($home_categories as $index => $category): ?>
                    <a class="pathway-card" href="all_course.php?category_id=<?php echo (int)$category['id']; ?>">
                        <span class="pathway-index"><?php echo str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                        <span class="pathway-name"><?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="pathway-arrow" aria-hidden="true">↗</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="pathway-empty"><p>Browse the current course catalogue to find an available training programme.</p><a href="all_course.php">Browse courses <span aria-hidden="true">→</span></a></div>
        <?php endif; ?>
    </section>

    <section class="classic-home-intro" aria-labelledby="classic-intro-title">
        <div class="classic-home-intro-inner">
            <p class="section-kicker">Welcome to NVTI Baddegama</p>
            <h2 id="classic-intro-title">Practical training for a confident future</h2>
            <p>Explore vocational courses, build practical skills and prepare for the next step in your career at the National Vocational Training Institute Baddegama.</p>
            <div class="classic-home-pillars">
                <article><span>01</span><div><h3>Learn by doing</h3><p>Build practical skills through hands-on training.</p></div></article>
                <article><span>02</span><div><h3>Train with purpose</h3><p>Prepare for real opportunities and recognized pathways.</p></div></article>
                <article><span>03</span><div><h3>Grow with confidence</h3><p>Take the next step toward a skilled, independent future.</p></div></article>
            </div>
        </div>
    </section>

    <?php if ($home_leaders): ?>
        <section class="home-leaders-section" aria-labelledby="home-leaders-title">
            <div class="home-leaders-inner">
                <header class="home-leaders-heading">
                    <p class="section-kicker">The people behind your training</p>
                    <h2 id="home-leaders-title">Our Leaders</h2>
                    <p>Meet the active staff members guiding training and services at NVTI Baddegama.</p>
                </header>
                <div class="home-leaders-grid">
                    <?php foreach ($home_leaders as $leader):
                        $leader_name = trim(($leader['first_name'] ?? '') . ' ' . ($leader['last_name'] ?? ''));
                        $leader_photo = trim((string)($leader['profile_photo'] ?? ''));
                        $leader_photo_path = '../uploads/profile_photos/' . basename($leader_photo);
                        $leader_has_photo = $leader_photo !== '' && file_exists(__DIR__ . '/../uploads/profile_photos/' . basename($leader_photo));
                    ?>
                        <article class="home-leader-card">
                            <div class="home-leader-portrait">
                                <?php if ($leader_has_photo): ?>
                                    <img src="<?php echo htmlspecialchars($leader_photo_path, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($leader_name, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="home-leader-avatar" aria-hidden="true"><?php echo htmlspecialchars(strtoupper(substr($leader_name, 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="home-leader-content">
                                <p class="home-leader-position"><?php echo htmlspecialchars((string)$leader['position'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <h3><?php echo htmlspecialchars($leader_name, ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="home-leader-description"><?php echo htmlspecialchars($leader_role_descriptions[$leader['position']] ?? 'Supports the delivery of vocational training and services at NVTI Baddegama.', ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="home-leaders-action"><a href="staff.php">Meet all staff <span aria-hidden="true">&#8594;</span></a></div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($home_courses): ?>
        <section class="course-preview-section" aria-labelledby="course-preview-title">
            <div class="section-shell">
                <div class="section-heading-row">
                    <div><p class="section-kicker">Current training opportunities</p><h2 id="course-preview-title">Courses to get you moving</h2></div>
                    <a class="section-heading-link" href="all_course.php">Full course catalogue <span aria-hidden="true">↗</span></a>
                </div>
                <div class="course-preview-grid">
                    <?php foreach ($home_courses as $course): ?>
                        <article class="course-preview-card">
                            <div class="course-preview-meta"><span><?php echo htmlspecialchars($course['course_type'] ?? 'Vocational training', ENT_QUOTES, 'UTF-8'); ?></span><span>NVQ <?php echo htmlspecialchars((string)$course['nvq_level'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                            <h3><?php echo htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo ((int)$course['course_duration'] > 24) ? htmlspecialchars((string)$course['course_duration'], ENT_QUOTES, 'UTF-8') . ' training hours' : htmlspecialchars((string)$course['course_duration'], ENT_QUOTES, 'UTF-8') . ' months'; ?></p>
                            <a href="course_details.php?course_no=<?php echo rawurlencode((string)$course['course_no']); ?>">Course details <span aria-hidden="true">→</span></a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="learning-section section-shell" aria-labelledby="learning-title">
        <div class="learning-intro">
            <p class="section-kicker">Training built around doing</p>
            <h2 id="learning-title">Learn it. Practise it. Take it further.</h2>
            <p>At NVTI Baddegama, learning connects practical training with the confidence and knowledge to pursue a career.</p>
            <a class="institution-text-link" href="about.php">Discover the institute <span aria-hidden="true">→</span></a>
        </div>
        <ol class="learning-steps">
            <li><span>01</span><div><h3>Choose a pathway</h3><p>Compare available courses and find a subject that fits your interests.</p></div></li>
            <li><span>02</span><div><h3>Build practical skills</h3><p>Develop your knowledge through vocational learning and hands-on practice.</p></div></li>
            <li><span>03</span><div><h3>Prepare for what is next</h3><p>Take your training toward further study, assessment or employment.</p></div></li>
        </ol>
    </section>

        <section class="student-voices-section" aria-labelledby="voices-title">
            <div class="section-shell">
                <div class="section-heading-row">
                    <div><p class="section-kicker">Experiences from our learners</p><h2 id="voices-title">Student voices</h2></div>
                    <a class="section-heading-link" href="success_stories.php">More student stories <span aria-hidden="true">↗</span></a>
                </div>
                <div class="student-voices-grid">
                    <?php if ($home_feedback): foreach ($home_feedback as $item): ?>
                        <figure class="student-voice-card">
                            <div class="student-voice-stars" aria-label="Rated <?php echo min(5, max(0, (int)$item['rating'])); ?> out of 5">
                                <?php for ($star = 0; $star < min(5, max(0, (int)$item['rating'])); $star++): ?><span aria-hidden="true">★</span><?php endfor; ?>
                            </div>
                            <blockquote><?php echo htmlspecialchars($item['feedback'], ENT_QUOTES, 'UTF-8'); ?></blockquote>
                            <figcaption><?php echo htmlspecialchars($item['user_name'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
                        </figure>
                    <?php endforeach; else: ?>
                        <p class="student-voices-empty">There are no published student reviews yet. You can still share your experience with the institute.</p>
                    <?php endif; ?>
                </div>
                <div class="feedback-action"><button id="openFeedbackModal" class="institution-text-link" type="button">Share your experience <span aria-hidden="true">→</span></button></div>
            </div>
        </section>

    <section class="admissions-cta section-shell" aria-labelledby="admissions-title">
        <div><p class="section-kicker">Your next step starts here</p><h2 id="admissions-title">Ready to choose your course?</h2><p>Review the courses on offer or contact the institute for guidance with your application.</p></div>
        <div class="admissions-cta-actions"><a class="home-button home-button-light" href="all_course.php">Browse courses <span aria-hidden="true">↗</span></a><a class="admissions-secondary-link" href="register.php">Apply to NVTI <span aria-hidden="true">→</span></a></div>
    </section>
</main>

    <dialog id="feedbackModal" class="feedback-dialog" aria-labelledby="feedback-dialog-title">
        <form method="dialog" class="feedback-dialog-heading"><h2 id="feedback-dialog-title">Share your experience</h2><button type="submit" aria-label="Close feedback form">×</button></form>
        <form action="../lib/process_feedback.php" method="POST" class="feedback-dialog-form">
            <label for="feedback-name">Your name</label><input id="feedback-name" name="name" autocomplete="name" maxlength="100" required>
            <label for="feedback-rating">Your rating</label><select id="feedback-rating" name="rating" required><option value="">Choose a rating</option><option value="5">5 — Excellent</option><option value="4">4 — Very good</option><option value="3">3 — Good</option><option value="2">2 — Fair</option><option value="1">1 — Needs improvement</option></select>
            <label for="feedback-text">Your feedback</label><textarea id="feedback-text" name="feedback" rows="4" maxlength="1500" required></textarea>
            <button class="home-button home-button-primary" type="submit">Send feedback</button>
        </form>
    </dialog>
    <script>
        (() => {
            const dialog = document.getElementById('feedbackModal');
            const openButton = document.getElementById('openFeedbackModal');
            if (!dialog || !openButton) return;
            openButton.addEventListener('click', () => dialog.showModal());
            dialog.addEventListener('click', event => {
                const bounds = dialog.getBoundingClientRect();
                if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
            });
        })();
    </script>
<?php include_once('../include/footer.php'); ?>
