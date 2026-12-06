<?php
/**
 * MAIN NAVIGATION (Member 1's file, updated to show login state)
 * Included on every page right after header.php. It shows TWO different menus:
 *   - logged in  -> top bar with account links + slide-out drawer menu (js/drawer.js)
 *   - logged out -> normal top menu with Log in / Get Started (mobile toggle in js/main.js)
 * session.php only reads the session, it needs no database, so pages that
 * don't use the database (like index.php) still know who is logged in.
 */
require_once __DIR__ . '/session.php';

// Which page are we on? e.g. "explore.php". Used to highlight the current link.
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');

// Main menu: file name => label.
$navLinks = [
    'index.php'               => 'Home',
    'explore.php'             => 'Explore Venues',
    'accessibility-guide.php' => 'Accessibility Guide',
    'about.php'               => 'About',
];

// First name of the logged-in user. The session key may differ, so we
// try the likely ones and fall back to "My account".
$navFirstName = 'My account';
if (isLoggedIn()) {
    $fullName = trim((string) ($_SESSION['user_name']
        ?? $_SESSION['full_name']
        ?? $_SESSION['user_full_name']
        ?? ''));
    if ($fullName !== '') {
        $navFirstName = explode(' ', $fullName)[0];
    }
}
?>

<?php // ===== MENU 1: shown when the user IS logged in ===== ?>
<?php if (isLoggedIn()): ?>
<?php
    // Logged in: the main pages live in a slide-out menu on the left (☰),
    // the account links stay at the top.
    $accountLinks = [
        'saved-places.php' => 'Saved places',
        'my-requests.php'  => 'My requests',
        'my-reports.php'   => 'My reports',
    ];
?>
<header class="site-header">
    <nav class="navbar container navbar-member" aria-label="Account">

        <div class="nav-left">
            <button type="button" class="drawer-toggle" id="drawerToggle"
                    aria-expanded="false" aria-controls="siteDrawer" aria-label="Open main menu">
                <span></span><span></span><span></span>
            </button>
            <a href="index.php" class="brand">
                <span class="brand-icon">A</span>
                <span>Access<span class="brand-highlight">Able</span></span>
            </a>
        </div>

        <div class="nav-actions nav-member-actions">
            <span class="nav-user-name">Hi, <?= htmlspecialchars($navFirstName) ?></span>
            <?php foreach ($accountLinks as $file => $label): ?>
                <a href="<?= $file ?>" class="login-link"
                   <?= $currentPage === $file ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a>
            <?php endforeach; ?>
            <a href="logout.php" class="login-link">Log out</a>
        </div>

    </nav>
</header>

<!-- Slide-out main menu (opened by the ☰ button) -->
<div class="drawer-backdrop" id="drawerBackdrop" hidden></div>
<nav class="site-drawer" id="siteDrawer" aria-label="Main menu" hidden>
    <div class="drawer-head">
        <a href="index.php" class="brand">
            <span class="brand-icon">A</span>
            <span>Access<span class="brand-highlight">Able</span></span>
        </a>
        <button type="button" class="drawer-close" id="drawerClose" aria-label="Close main menu">&times;</button>
    </div>

    <ul class="drawer-links">
        <?php foreach ($navLinks as $file => $label): ?>
            <li><a href="<?= $file ?>"
                   <?= $currentPage === $file ? 'class="active" aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a></li>
        <?php endforeach; ?>
    </ul>

    <!-- On small screens the account links move in here too, so the top bar fits -->
    <div class="drawer-account">
        <p class="drawer-label">Your account</p>
        <ul class="drawer-links">
            <?php foreach ($accountLinks as $file => $label): ?>
                <li><a href="<?= $file ?>"
                       <?= $currentPage === $file ? 'class="active" aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a></li>
            <?php endforeach; ?>
            <li><a href="logout.php">Log out</a></li>
        </ul>
    </div>
</nav>
<script src="js/drawer.js" defer></script>

<?php // ===== MENU 2: shown when the user is NOT logged in ===== ?>
<?php else: ?>
<header class="site-header">
    <nav class="navbar container" aria-label="Main navigation">

        <a href="index.php" class="brand">
            <span class="brand-icon">A</span>
            <span>Access<span class="brand-highlight">Able</span></span>
        </a>

        <?php // Hamburger button for small screens; aria-expanded tells screen readers if the menu is open. ?>
        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="navLinks">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="nav-links" id="navLinks">

            <?php // Loop through $navLinks; the current page gets class "active". ?>
            <?php foreach ($navLinks as $file => $label): ?>
                <a href="<?= $file ?>"
                   <?= $currentPage === $file ? 'class="active" aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                </a>
            <?php endforeach; ?>

            <div class="nav-actions">
                <?php if (isLoggedIn()): ?>
                    <!-- Logged in: name, Saved places, My requests, My reports and Log out -->
                    <span class="nav-user-name">Hi, <?= htmlspecialchars($navFirstName) ?></span>
                    <a href="saved-places.php"
                       class="login-link"
                       <?= $currentPage === 'saved-places.php' ? 'aria-current="page"' : '' ?>>Saved places</a>
                    <a href="my-requests.php"
                       class="login-link"
                       <?= $currentPage === 'my-requests.php' ? 'aria-current="page"' : '' ?>>My requests</a>
                    <a href="my-reports.php"
                       class="login-link"
                       <?= $currentPage === 'my-reports.php' ? 'aria-current="page"' : '' ?>>My reports</a>
                    <a href="logout.php" class="login-link">Log out</a>
                <?php else: ?>
                    <!-- Logged out: Log in and Get Started -->
                    <a href="login.php" class="login-link">Log in</a>
                    <a href="register.php" class="btn btn-primary nav-register">Get Started</a>
                <?php endif; ?>
            </div>
        </div>

    </nav>
</header>
<?php endif; ?>