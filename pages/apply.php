<?php
session_start();
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$sent  = false;
$error = '';
$prefill = isset($_GET['course']) ? trim((string) $_GET['course']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $name    = clean($_POST['name'] ?? '', 120);
    $email   = clean($_POST['email'] ?? '', 160);
    $phone   = clean($_POST['phone'] ?? '', 40);
    $country = clean($_POST['country'] ?? '', 60);
    $course  = clean($_POST['course'] ?? '', 60);
    $qual    = clean($_POST['qualification'] ?? '', 160);
    $message = clean($_POST['message'] ?? '', 1500);

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $country === '') {
        $error = 'Please provide your name, a valid email address and your country.';
    } elseif ($course !== '' && !find_course($course)) {
        $error = 'Please choose a valid programme from the list.';
    } else {
        save_submission('application', compact('name', 'email', 'phone', 'country', 'course', 'qual', 'message'));
        $sent = true;
    }
}

$PAGE_TITLE = 'Apply Online';
$PAGE_DESC  = 'Apply online for SACTD teacher development programmes. Complete the application form and our admissions team will contact you.';
$ACTIVE     = 'apply';
$PAGE_HEAD  = page_banner(
    'Apply Online',
    'Complete the form below to apply for an SACTD programme. Our admissions team will contact you about the next steps.',
    [['Home', url('index.php')], ['Apply Online', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div>
                <?php if ($sent): ?>
                    <div class="notice notice-ok">Thank you, <?= e(clean($_POST['name'] ?? '', 120)) ?>. Your application has been received. Our admissions team will be in touch shortly.</div>
                <?php elseif ($error): ?>
                    <div class="notice notice-err"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="form-card">
                    <h2 style="margin-top:0;">Application form</h2>
                    <form method="post" class="form-grid">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="field">
                            <label for="name">Full name</label>
                            <input id="name" name="name" maxlength="120" required>
                        </div>
                        <div class="field">
                            <label for="email">Email address</label>
                            <input id="email" name="email" type="email" maxlength="160" required>
                        </div>
                        <div class="field">
                            <label for="phone">Phone</label>
                            <input id="phone" name="phone" maxlength="40" placeholder="+94 ...">
                        </div>
                        <div class="field">
                            <label for="country">Country</label>
                            <select id="country" name="country" required>
                                <option value="">Select your country</option>
                                <?php foreach ($COUNTRIES as $c): ?>
                                    <option value="<?= e($c) ?>"><?= e($c) ?></option>
                                <?php endforeach; ?>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="field full">
                            <label for="course">Programme</label>
                            <select id="course" name="course" data-prefill-course>
                                <option value="">Select a programme</option>
                                <?php foreach ($COURSES as $c): ?>
                                    <option value="<?= e($c['no']) ?>"<?= $c['no'] === $prefill ? ' selected' : '' ?>><?= $c['title'] ?> (<?= e($c['no']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <span class="hint">Not sure which programme? <a href="<?= e(url('pages/courses.php')) ?>">Browse all programmes</a>.</span>
                        </div>
                        <div class="field full">
                            <label for="qualification">Highest qualification</label>
                            <input id="qualification" name="qualification" maxlength="160" placeholder="e.g. B.Ed, Diploma in Teaching">
                        </div>
                        <div class="field full">
                            <label for="message">Additional information (optional)</label>
                            <textarea id="message" name="message" rows="4" maxlength="1500"></textarea>
                        </div>
                        <div class="field full">
                            <button class="btn btn-primary" type="submit">Submit application</button>
                        </div>
                    </form>
                </div>
            </div>

            <aside>
                <div class="side-card">
                    <h3 style="margin-top:0;">Admissions information</h3>
                    <p style="color:var(--muted);font-size:.92rem;">Applications are reviewed on a rolling basis. Please keep your contact details up to date.</p>
                    <div class="fact-row"><span>Admissions</span><span><?= e(SITE_PHONE) ?></span></div>
                    <div class="fact-row"><span>Email</span><span><?= e(SITE_EMAIL) ?></span></div>
                    <div class="fact-row"><span>Location</span><span><?= e(SITE_ADDRESS) ?></span></div>
                    <div style="margin-top:18px;">
                        <a class="btn btn-outline btn-block" href="<?= e(PROSPECTUS_URL) ?>" target="_blank" rel="noopener">Download prospectus (PDF)</a>
                    </div>
                </div>
                <div class="side-card" style="margin-top:20px;">
                    <h3 style="margin-top:0;">How it works</h3>
                    <ul class="detail-list" style="margin:0;">
                        <li>Submit your application online.</li>
                        <li>Admissions team reviews your application.</li>
                        <li>We contact you for supporting documents.</li>
                        <li>Confirm your place and begin the programme.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
