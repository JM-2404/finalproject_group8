<?php
/**
 * ACCESSIBILITY GUIDE
 * What each feature means, how the score works and tips for planning a visit.
 * The features and their weights come straight from the database.
 */
require_once __DIR__ . '/includes/functions.php';

// DATABASE: every feature with its name, description and weight (points).
$features = getFeatures();

// Who each feature helps most (by feature_key). Unknown keys simply show no line.
$helps = [
    'wheelchairEntrance' => 'Wheelchair users, people using walkers, parents with buggies',
    'ramps'              => 'Wheelchair and mobility-aid users, anyone who finds steps hard',
    'elevator'           => 'Anyone who cannot use stairs, including older visitors',
    'accessibleToilet'   => 'Wheelchair users and people who need support rails or more space',
    'parking'            => 'Drivers and passengers with limited mobility',
    'wideDoors'          => 'Wheelchair users and people with mobility aids',
    'tactileGuidance'    => 'Blind and partially sighted visitors',
    'brailleSignage'     => 'Blind and partially sighted visitors who read braille',
];

// Score bands shown in the "How the score works" table: [range, label, meaning].
$bands = [
    ['85–100', 'Excellent', 'Almost every feature is confirmed.'],
    ['70–84',  'Good',      'Most features are confirmed. Check the ones that matter to you.'],
    ['50–69',  'Fair',      'Several features are missing or not yet verified.'],
    ['25–49',  'Limited',   'Many features are missing or unknown. Plan carefully.'],
    ['0–24',   'Poor',      'Very few features are confirmed.'],
];

$pageTitle  = 'Accessibility Guide | AccessAble';
$pageStyles = ['css/info.css'];

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="info-page">

    <section class="info-hero">
        <div class="container">
            <p class="info-eyebrow">Accessibility Guide</p>
            <h1>Know what to expect before you go.</h1>
            <p class="info-lead">
                What each feature on AccessAble means, how the accessibility score is worked out,
                and how to plan a visit that works for you.
            </p>
            <nav class="info-toc" aria-label="On this page">
                <a href="#statuses">The three answers</a>
                <a href="#features">The 8 features</a>
                <a href="#score">How the score works</a>
                <a href="#tips">Planning a visit</a>
                <a href="#help">Help us improve</a>
            </nav>
        </div>
    </section>

    <!-- Statuses -->
    <section class="container info-section" id="statuses" aria-labelledby="statuses-heading">
        <h2 id="statuses-heading">The three answers</h2>
        <p>Every feature at every venue has one of three answers. We always show a symbol and words, never colour alone.</p>
        <ul class="status-list">
            <li class="status-available">
                <span class="status-symbol" aria-hidden="true">✓</span>
                <div><h3>Available</h3><p>The feature is there and has been recorded for this venue.</p></div>
            </li>
            <li class="status-unavailable">
                <span class="status-symbol" aria-hidden="true">✗</span>
                <div><h3>Not available</h3><p>The venue does not have this feature.</p></div>
            </li>
            <li class="status-unknown">
                <span class="status-symbol" aria-hidden="true">?</span>
                <div><h3>Not yet verified</h3><p>We do not know yet. It is never counted as available, so please check with the venue.</p></div>
            </li>
        </ul>
    </section>

    <!-- Features -->
    <section class="info-band" id="features" aria-labelledby="features-heading">
        <div class="container info-section">
            <h2 id="features-heading">The 8 features we check</h2>
            <p>Each feature carries points. The more important a feature is for getting in and around, the more points it is worth.</p>
            <ul class="feature-guide">
                <?php foreach ($features as $f): ?>
                    <li>
                        <span class="feature-icon" aria-hidden="true"><?= e($f['icon'] ?? '') ?></span>
                        <div>
                            <h3><?= e($f['name']) ?> <span class="feature-points"><?= (int) $f['weight'] ?> points</span></h3>
                            <?php if (!empty($f['description'])): ?>
                                <p><?= e($f['description']) ?>.</p>
                            <?php endif; ?>
                            <?php if (isset($helps[$f['feature_key']])): ?>
                                <p class="feature-helps"><strong>Helps:</strong> <?= e($helps[$f['feature_key']]) ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Score -->
    <section class="container info-section" id="score" aria-labelledby="score-heading">
        <h2 id="score-heading">How the score works</h2>
        <div class="info-split">
            <div>
                <p>
                    A venue's accessibility score is the total points of its features that are <strong>available</strong>.
                    Features that are not available or not yet verified add nothing. All 8 features together make 100.
                </p>
                <p class="info-example">
                    <strong>Example:</strong> a building with a wheelchair entrance (20), ramps (15), a lift (15)
                    and wide doors (10), but nothing else confirmed, scores <strong>60 out of 100</strong>.
                </p>
                <p>
                    The score is a quick way to compare places. It does not promise that a venue suits every person,
                    so always look at the features you need.
                </p>
            </div>
            <table class="band-table">
                <caption>What the score means</caption>
                <thead><tr><th scope="col">Score</th><th scope="col">Label</th><th scope="col">Meaning</th></tr></thead>
                <tbody>
                    <?php foreach ($bands as [$range, $label, $meaning]): ?>
                        <tr><td><?= e($range) ?></td><th scope="row"><?= e($label) ?></th><td><?= e($meaning) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tips -->
    <section class="info-band" id="tips" aria-labelledby="tips-heading">
        <div class="container info-section">
            <h2 id="tips-heading">Planning a visit</h2>
            <ol class="tips-list">
                <li><strong>Tick your needs first.</strong> On Explore, tick the features you need. Venue pages then tell you straight away whether a place meets them. Log in and save them so every page checks them for you.</li>
                <li><strong>Open the feature rows.</strong> Click a feature on a venue page to read the notes for that venue, such as where the ramp or lift is.</li>
                <li><strong>Treat "not yet verified" as a question.</strong> Use <em>Send a request to this venue</em> to ask before you travel.</li>
                <li><strong>Check the opening hours.</strong> Hours can change on public holidays and during university breaks, so call ahead if your visit depends on it.</li>
                <li><strong>Read recent reviews.</strong> Look at the accessibility rating, not just the overall one, and check the visit date.</li>
                <li><strong>Plan the journey.</strong> Use <em>Get directions</em> on the venue page, and send the link to your phone by WhatsApp or text.</li>
            </ol>
        </div>
    </section>

    <!-- Help -->
    <section class="container info-section" id="help" aria-labelledby="help-heading">
        <h2 id="help-heading">Help us keep it accurate</h2>
        <ul class="info-cards">
            <li><h3>Write a review</h3><p>Rate how accessible a place felt and describe what helped or got in the way.</p></li>
            <li><h3>Ask a venue</h3><p>Send a request about a feature that is missing or not yet verified.</p></li>
            <li><h3>Report a problem</h3><p>Use <em>Something wrong on this page?</em> at the bottom of any venue page. Follow it under <a href="my-reports.php">My reports</a>.</p></li>
        </ul>
        <p class="info-cta-inline"><a href="explore.php" class="btn btn-primary">Explore venues</a></p>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
