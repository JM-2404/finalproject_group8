<?php
/**
 * AccessAble — Shared page footer (bottom of every page)
 *
 * Shows the logo, quick links and contact details, then loads js/main.js.
 * Contact details come from includes/contact-info.php so they are set in one place.
 */
require_once __DIR__ . '/contact-info.php'; ?>

<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-brand">
            <a href="index.php" class="brand footer-logo">
                <span class="brand-icon">A</span>
                <span>Access<span class="brand-highlight">Able</span></span>
            </a>

            <p>
                Making accessibility information easier to find,
                one space at a time.
            </p>

            <p class="footer-tagline">
                Every space should welcome everyone.
            </p>
        </div>

        <div class="footer-column">
            <h3>Explore</h3>
            <a href="index.php">Home</a>
            <a href="explore.php">Explore Venues</a>
            <a href="accessibility-guide.php">Accessibility Guide</a>
        </div>

        <div class="footer-column">
            <h3>About</h3>
            <a href="about.php#mission">Our Mission</a>
            <a href="about.php#team">Meet the Team</a>
            <a href="register.php">Join AccessAble</a>
            <a href="login.php">Log In</a>
        </div>

        <?php // Contact column: the values are constants defined in contact-info.php ?>
        <div class="footer-column">
            <h3>Get in touch</h3>
            <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL) ?>">
                <span aria-hidden="true">&#9993;</span>
                <?= htmlspecialchars(CONTACT_EMAIL) ?>
            </a>
            <a href="tel:<?= htmlspecialchars(CONTACT_PHONE_LINK) ?>">
                <span aria-hidden="true">&#9742;</span>
                <?= htmlspecialchars(CONTACT_PHONE) ?>
            </a>
            <p><?= htmlspecialchars(CONTACT_LOCATION) ?></p>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> AccessAble. All rights reserved.</p>
        <p>Designed with inclusion in mind.</p>
    </div>
</footer>

<?php // Site-wide JavaScript (loaded last so the page HTML exists first). ?>
<script src="js/main.js"></script>
</body>
</html>
