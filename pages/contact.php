<?php
session_start();
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$sent  = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
    $name    = clean($_POST['name'] ?? '', 120);
    $email   = clean($_POST['email'] ?? '', 160);
    $phone   = clean($_POST['phone'] ?? '', 40);
    $subject = clean($_POST['subject'] ?? '', 160);
    $message = clean($_POST['message'] ?? '', 2000);

    if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide your name, a valid email address and a message.';
    } else {
        save_contact_inquiry(compact('name', 'email', 'phone', 'subject', 'message'));
        save_submission('contact', compact('name', 'email', 'phone', 'subject', 'message'));
        $sent = true;
    }
}

$PAGE_TITLE = 'Contact';
$PAGE_DESC  = 'Contact the South Asian Centre for Teacher Development (SACTD) for inquiries, collaborations and more information.';
$ACTIVE     = 'contact';
$PAGE_HEAD  = page_banner(
    'Contact Us',
    'Whether you are an educator, researcher, policymaker or development partner, we would love to hear from you.',
    [['Home', url('index.php')], ['Contact', null]]
);

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div>
                <?php if ($sent): ?>
                    <div class="notice notice-ok">Thank you, <?= e(clean($_POST['name'] ?? '', 120)) ?>. Your message has been received and our team will get back to you shortly.</div>
                <?php elseif ($error): ?>
                    <div class="notice notice-err"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="form-card">
                    <h2 style="margin-top:0;">Send us a message</h2>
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
                            <label for="phone">Phone (optional)</label>
                            <input id="phone" name="phone" maxlength="40">
                        </div>
                        <div class="field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" maxlength="160" placeholder="e.g. Partnership inquiry">
                        </div>
                        <div class="field full">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="6" maxlength="2000" required></textarea>
                        </div>
                        <div class="field full">
                            <button class="btn btn-primary" type="submit">Send message</button>
                        </div>
                    </form>
                </div>
            </div>

            <aside>
                <div class="side-card">
                    <h3 style="margin-top:0;">Reach us</h3>
                    <div class="fact-row"><span>Address</span><span><?= e(SITE_ADDRESS) ?></span></div>
                    <div class="fact-row"><span>Phone</span><span><a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a></span></div>
                    <div class="fact-row"><span>Email</span><span><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></span></div>
                    <div class="fact-row"><span>Facebook</span><span><a href="<?= e(SITE_FB) ?>" target="_blank" rel="noopener">sactd.lk</a></span></div>
                    <div style="margin-top:18px;">
                        <a class="btn btn-outline btn-block" href="<?= e(SITE_MAP) ?>" target="_blank" rel="noopener">View on map</a>
                    </div>
                </div>
                <div class="side-card" style="margin-top:20px;">
                    <h3 style="margin-top:0;">Downloads</h3>
                    <ul class="footer-list">
                        <?php foreach ($DOWNLOADS as $d): ?>
                            <li><a href="<?= e($d['file']) ?>" target="_blank" rel="noopener"><?= e($d['title']) ?> (<?= e($d['type']) ?>)</a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
