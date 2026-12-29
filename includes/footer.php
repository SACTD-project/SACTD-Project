<?php
/**
 * Shared site footer.
 * Optional: set $SHOW_FEEDBACK = true before including to render the feedback dialog.
 */
$SHOW_FEEDBACK = $SHOW_FEEDBACK ?? false;
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <img src="<?= e(SITE_LOGO) ?>" alt="<?= e(SITE_SHORT) ?> logo">
                    <strong style="color:#fff;"><?= e(SITE_SHORT) ?></strong>
                </div>
                <p style="font-size:.92rem;">The South Asian Centre for Teacher Development is a UNESCO Category 2 Centre in Meepe, Sri Lanka, dedicated to transforming teacher education across South Asia.</p>
                <div class="social">
                    <?php if (!empty(SITE_FACEBOOK)): ?>
                    <a href="<?= e(SITE_FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty(SITE_X)): ?>
                    <a href="<?= e(SITE_X) ?>" target="_blank" rel="noopener" aria-label="X">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.45-6.231z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty(SITE_YOUTUBE)): ?>
                    <a href="<?= e(SITE_YOUTUBE) ?>" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.216a3 3 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.376 2.535A3 3 0 0 0 .697 6.216c-.45 1.014-.675 2.117-.675 3.278 0 1.162.225 2.265.675 3.278a3 3 0 0 0 2.122 2.136c1.872 2.535 9.376 2.535 9.376 2.535s7.504 0 9.376-2.535a3 3 0 0 0 2.122-2.136c.45-1.013.675-2.116.675-3.278 0-1.162-.224-2.265-.674-3.278m0 10.944a.81.81 0 0 1-.544.158l-2.01-.45a.45.45 0 0 1-.27-.408v-2.73a.45.45 0 0 1 .27-.408l2.01-.45a.81.81 0 0 1 1.083-.262l1.5 1.32a.45.45 0 0 1 0 .546l-1.5 1.32a.81.81 0 0 1-.543.158z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty(SITE_INSTAGRAM)): ?>
                    <a href="<?= e(SITE_INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C8.74 0 5.76 1.01 3.51 2.76c-2.24 1.78-3.62 4.8-3.62 8.18 0 3.38 1.38 6.4 3.62 8.18 2.24 1.78 5.22 2.79 8.49 2.79s6.25-1.01 8.49-2.79c2.24-1.78 3.62-4.8 3.62-8.18 0-3.38-1.38-6.4-3.62-8.18C18.24 1.01 15.26 0 12 0zm0 2.16c3.21 0 5.75 1.02 7.69 2.73 1.94 1.71 3.1 4.18 3.1 6.94 0 2.76-1.16 5.23-3.1 6.94-1.94 1.71-4.48 2.73-7.69 2.73-3.21 0-5.75-1.02-7.69-2.73-1.94-1.71-3.1-4.18-3.1-6.94 0-2.76 1.16-5.23 3.1-6.94 1.94-1.71 4.48-2.73 7.69-2.73zm0 10.32c-2.36 0-4.28-1.4-5.06-3.32.48-1.22 1.84-2.12 3.2-2.12 1.36 0 2.72.9 3.26 2.12-.78 1.92-2.7 3.32-5.07 3.32zm5.91-6.72c-.66 0-1.2-.5-1.2-1.15 0-.66.58-1.21 1.2-1.21.66 0 1.2.54 1.2 1.21 0 .65-.54 1.15-1.2 1.15zm-6.8-3.42c-.66 0-1.2-.49-1.2-1.15 0-.66.58-1.2 1.2-1.2.66 0 1.2.54 1.2 1.2 0 .66-.58 1.15-1.2 1.15zm12.72 3.42c-.66 0-1.2-.49-1.2-1.15 0-.66.58-1.2 1.2-1.2.66 0 1.2.54 1.2 1.2 0 .66-.58 1.15-1.2 1.15z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty(SITE_LINKEDIN)): ?>
                    <a href="<?= e(SITE_LINKEDIN) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.784 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <?php endif; ?>
                    <a href="tel:<?= e(SITE_PHONE_RAW) ?>" aria-label="Call us">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h4>Explore</h4>
                <ul class="footer-list">
                    <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(url('pages/about.php')) ?>">About SACTD</a></li>
                    <li><a href="<?= e(url('pages/courses.php')) ?>">Programmes</a></li>
                    <li><a href="<?= e(url('pages/events.php')) ?>">Events</a></li>
                    <li><a href="<?= e(url('pages/staff.php')) ?>">Our Team</a></li>
                </ul>
            </div>

            <div>
                <h4>Quick Links</h4>
                <ul class="footer-list">
                    <li><a href="<?= e(url('pages/stories.php')) ?>">Success Stories</a></li>
                    <li><a href="<?= e(url('pages/apply.php')) ?>">Apply Online</a></li>
                    <li><a href="<?= e(url('pages/contact.php')) ?>">Contact Us</a></li>
                    <li><a href="<?= e(PROSPECTUS_URL) ?>" target="_blank" rel="noopener">Prospectus 2026 (PDF)</a></li>
                    <li><a href="https://www.unesco.org/" target="_blank" rel="noopener">UNESCO</a></li>
                </ul>
            </div>

            <div>
                <h4>Contact</h4>
                <ul class="footer-list">
                    <li><?= e(SITE_ADDRESS) ?></li>
                    <li><a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a></li>
                    <li><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
            <span><?= SITE_SUB ?></span>
        </div>
    </div>
</footer>

<?php if ($SHOW_FEEDBACK): ?>
<dialog class="modal" id="feedbackModal" aria-labelledby="feedback-title">
    <form method="dialog" class="modal-head">
        <h2 id="feedback-title">Share your feedback</h2>
        <button type="submit" aria-label="Close">&times;</button>
    </form>
    <form class="modal-body" action="<?= e(url('pages/submit_feedback.php')) ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="field">
            <label for="fb-name">Your name</label>
            <input id="fb-name" name="name" maxlength="100" required>
        </div>
        <div class="field">
            <label for="fb-role">Your role</label>
            <input id="fb-role" name="role" maxlength="120" placeholder="e.g. Secondary school teacher">
        </div>
        <div class="field">
            <label for="fb-rating">Rating</label>
            <select id="fb-rating" name="rating" required>
                <option value="">Choose a rating</option>
                <option value="5">5 &mdash; Excellent</option>
                <option value="4">4 &mdash; Very good</option>
                <option value="3">3 &mdash; Good</option>
                <option value="2">2 &mdash; Fair</option>
                <option value="1">1 &mdash; Needs improvement</option>
            </select>
        </div>
        <div class="field">
            <label for="fb-text">Comments</label>
            <textarea id="fb-text" name="feedback" rows="4" maxlength="1500" required></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Send feedback</button>
    </form>
</dialog>
<?php endif; ?>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
