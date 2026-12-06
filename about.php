<?php
/**
 * ABOUT ACCESSABLE
 * Mission, how it works, what we believe and the team.
 * To change a name or role, edit the $team list below.
 */
// session.php only (no database needed on this page) so the menu knows who is logged in.
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/contact-info.php';

// The team: an array of people. The Team section below loops over it to print a card each.
$team = [
    ['name' => 'Joshua Elvis Hanson',          'role' => 'Chief Executive Officer',
     'about' => 'Sets the vision for AccessAble and leads the team.'],
    ['name' => 'Janice Middleton-Dodbe',       'role' => 'Chief Operating Officer',
     'about' => 'Keeps the project running day to day and makes sure we deliver.'],
    ['name' => 'Frank Elikem Ameyibor',        'role' => 'Head of Product and Experience',
     'about' => 'Shapes how AccessAble looks and feels, page by page.'],
    ['name' => 'Darrell Yram Fiam-Coblavie',   'role' => 'Chief Technology Officer',
     'about' => 'Builds and runs the platform, from the database to the search.'],
    ['name' => 'Prince Adjei',                 'role' => 'Head of Accessibility Research and Community',
     'about' => 'Gathers venue information and turns visitor feedback into better data.'],
];

/** "Joshua Elvis Hanson" -> "JH" */
function teamInitials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}

$pageTitle  = 'About | AccessAble';
$pageStyles = ['css/info.css'];

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="info-page">

    <!-- Intro -->
    <section class="info-hero">
        <div class="container">
            <p class="info-eyebrow">About AccessAble</p>
            <h1>Every space should welcome everyone.</h1>
            <p class="info-lead">
                AccessAble is built for people with disabilities. We help you find public places in Ghana
                and know, before you go, whether they will work for you.
            </p>
        </div>
    </section>

    <!-- Mission -->
    <section class="container info-section" id="mission" aria-labelledby="mission-heading">
        <div class="info-split">
            <div>
                <h2 id="mission-heading">Our mission</h2>
                <p class="mission-statement">
                    Our mission is to give people with disabilities the information they need to go
                    anywhere with confidence.
                </p>
                <p>
                    Wheelchair users, people with limited mobility, and blind and partially sighted
                    visitors often only find out that a place is not accessible when they arrive:
                    a step at the entrance, no lift to the floor they need, or no toilet they can use.
                    That wastes time, money and energy, and too often it means staying at home.
                </p>
                <p>
                    AccessAble changes that. We record what each venue really offers, say clearly when
                    something is not yet verified, and let you check a place against your own needs
                    before you leave home. We start with universities, restaurants, tourist sites,
                    airports and recreation centres across Ghana.
                </p>
                <p>
                    Information alone is not the goal. By showing where access is missing, we also help
                    people ask venues to do better, so that more places welcome everyone.
                </p>
            </div>
            <ul class="info-stats" aria-label="What AccessAble checks">
                <li><strong>8</strong><span>accessibility features checked at every venue</span></li>
                <li><strong>3</strong><span>clear answers for each: available, not available or not yet verified</span></li>
                <li><strong>0–100</strong><span>accessibility score, so places are easy to compare</span></li>
            </ul>
        </div>
    </section>

    <!-- How it works -->
    <section class="info-band" aria-labelledby="how-heading">
        <div class="container info-section">
            <h2 id="how-heading">How AccessAble works</h2>
            <ol class="info-steps">
                <li>
                    <span class="step-number" aria-hidden="true">1</span>
                    <h3>Tell us what you need</h3>
                    <p>Tick the features that matter to you on the Explore page, or save them to your account.</p>
                </li>
                <li>
                    <span class="step-number" aria-hidden="true">2</span>
                    <h3>Check before you go</h3>
                    <p>Each venue page shows whether it meets your needs, its score, opening hours, a map and reviews.</p>
                </li>
                <li>
                    <span class="step-number" aria-hidden="true">3</span>
                    <h3>Share what you find</h3>
                    <p>Write a review, ask a venue about a missing feature, or report anything that is wrong.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- Values -->
    <section class="container info-section" aria-labelledby="values-heading">
        <h2 id="values-heading">What we believe</h2>
        <ul class="info-cards">
            <li>
                <h3><span aria-hidden="true">✓</span> Honest information</h3>
                <p>If we do not know something, we say "not yet verified". Unknown never counts as available.</p>
            </li>
            <li>
                <h3><span aria-hidden="true">♿</span> Built with and for people with disabilities</h3>
                <p>The site works with a keyboard and screen readers, and never shows meaning by colour alone.</p>
            </li>
            <li>
                <h3><span aria-hidden="true">💬</span> Powered by visitors</h3>
                <p>Reviews, requests and reports from people who visit keep the information accurate.</p>
            </li>
        </ul>
    </section>

    <!-- Team -->
    <section class="info-band" id="team" aria-labelledby="team-heading">
        <div class="container info-section">
            <h2 id="team-heading">Meet the team</h2>
            <p>The people building AccessAble.</p>
            <ul class="team-grid">
                <?php foreach ($team as $person): ?>
                    <li class="team-card">
                        <span class="team-avatar" aria-hidden="true"><?= htmlspecialchars(teamInitials($person['name'])) ?></span>
                        <h3><?= htmlspecialchars($person['name']) ?></h3>
                        <p class="team-role"><?= htmlspecialchars($person['role']) ?></p>
                        <p><?= htmlspecialchars($person['about']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Get in touch -->
    <section class="container info-section" id="contact" aria-labelledby="contact-heading">
        <div class="info-cta">
            <div>
                <h2 id="contact-heading">Get involved</h2>
                <p>
                    Join AccessAble to save places, write reviews and help keep venue information accurate.
                    Found a mistake on a venue page? Use <strong>Something wrong on this page? Report it</strong>
                    at the bottom of that page.
                </p>
                <p class="contact-lines">
                    Email us at <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
                    or call <a href="tel:<?= e(CONTACT_PHONE_LINK) ?>"><?= e(CONTACT_PHONE) ?></a>.
                </p>
            </div>
            <div class="info-cta-buttons">
                <?php if (isLoggedIn()): ?>
                    <a href="explore.php" class="btn btn-primary">Explore venues</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Join AccessAble</a>
                    <a href="explore.php" class="btn btn-outline">Explore venues</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
