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
                    <a href="<?= e(SITE_FB) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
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
