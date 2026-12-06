<?php
/**
 * HOME PAGE (index.php) — the first page visitors see.
 *
 * Sections, top to bottom: hero, search box (sends you to explore.php),
 * live numbers from the database, 5 category cards, top-rated places,
 * accessibility feature cards, "how it works", mission, call to action.
 *
 * The PHP at the top prepares the data; the HTML below prints it.
 */
$pageTitle = "AccessAble | Find Spaces That Welcome Everyone";

// Live numbers and the top-rated places come from the database.
// If the database cannot be reached, the home page still shows without them.
require_once __DIR__ . '/includes/explore-functions.php';
require_once __DIR__ . '/includes/category-art.php';
// DATABASE: get every venue. try/catch = if the database fails, carry on with an empty list.
try {
    $allVenues = getExploreVenues();
} catch (Throwable $e) {
    $allVenues = [];
}

// Count venues, reviews and campuses for the "in numbers" strip.
// A university with no parent is a whole campus, so it is counted separately.
$stats = ['venues' => 0, 'reviews' => 0, 'campuses' => 0];
$candidates = [];
foreach ($allVenues as $v) {
    $isUniversity = $v['group'] === 'universities' && $v['parentId'] === null;
    if ($isUniversity) {
        $stats['campuses']++;
        continue;
    }
    $stats['venues']++;
    $stats['reviews'] += (int) $v['reviewCount'];
    $candidates[] = $v;
}

// Top rated for accessibility: highest score first, then rating,
// and at most one place from each group so the row stays varied.
// usort sorts with our own rule; <=> (spaceship) compares score first, then rating.
usort($candidates, function ($a, $b) {
    return [(int) $b['score'], (float) $b['rating']] <=> [(int) $a['score'], (float) $a['rating']];
});
$topRated = [];
$usedGroups = [];
foreach ($candidates as $v) {
    if (isset($usedGroups[$v['group']])) {
        continue;
    }
    $usedGroups[$v['group']] = true;
    $topRated[] = $v;
    if (count($topRated) === 4) {
        break;
    }
}

// Small score ring, the same style as on the venue page.
function homeScoreRing(int $score): string
{
    $score  = max(0, min(100, $score));
    $band   = $score >= 70 ? 'high' : ($score >= 50 ? 'mid' : 'low');
    // The ring is an SVG circle. Circumference = 2πr; the dash offset hides the
    // part of the circle that the score does not fill.
    $length = 2 * M_PI * 52;
    $offset = $length * (1 - $score / 100);
    return '<div class="home-score score-' . $band . '">'
         . '<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">'
         . '<circle class="ring-track" cx="60" cy="60" r="52"></circle>'
         . '<circle class="ring-value" cx="60" cy="60" r="52" stroke-dasharray="' . round($length, 1)
         . '" stroke-dashoffset="' . round($offset, 1) . '"></circle>'
         . '<text x="60" y="72" class="ring-number">' . $score . '</text></svg>'
         . '<span class="sr-only">Accessibility score ' . $score . ' out of 100</span></div>';
}

// Homepage category cards. Each "group" matches a group on explore.php.
$featuredVenues = [
    [
        "name" => "Universities",
        "location" => "Ashesi and Academic City",
        "alt" => "Aerial view of a university campus with buildings and green spaces",
        "description" => "Choose a university, then explore its buildings, facilities and accessibility information.",
        "image" => "https://res.cloudinary.com/bizzaboprod/image/upload/q_auto%2Cf_auto%2Cc_scale%2Cc_crop%2Cg_custom/v1680132964/yaehuu00wwhbvpdec7oc",
        "tag" => "Universities",
        "group" => "universities"
    ],
    [
        "name" => "Restaurants",
        "location" => "Across Ghana",
        "alt" => "Inside a restaurant dining area with tables, plants and hanging lamps",
        "description" => "Browse eateries across Ghana and check their accessibility before you visit.",
        "image" => "https://images.squarespace-cdn.com/content/v1/65cfd1369377d32bcd0051fa/5cd4f62f-c406-46d5-b2e6-e90bbcedd39c/Rose%2BGarden-%2BSheeda%2BTravel%2BTribe.jpg?format=1000w",
        "tag" => "Restaurants",
        "group" => "restaurants"
    ],
    [
        "name" => "Tourist Sites",
        "location" => "Across Ghana",
        "alt" => "Memorial park with a tall monument, statues and a reflecting pool",
        "description" => "Discover heritage sites, museums and attractions around the country.",
        "image" => "https://a.storyblok.com/f/69559/1920x1282/b25afa33da/accra-1947674_1920.jpg",
        "tag" => "Tourist Sites",
        "group" => "tourist-sites"
    ],
    [
        "name" => "Airports",
        "location" => "Across Ghana",
        "alt" => "Airport terminal building",
        "description" => "Check step-free access, toilets and other facilities at airports across Ghana.",
        "image" => "assets/venues/kotoka-international-airport.webp",
        "tag" => "Airports",
        "group" => "airports"
    ],
    [
        "name" => "Recreation",
        "location" => "Across Ghana",
        "alt" => "People enjoying a recreation centre",
        "description" => "Find sports, leisure and activity centres and see how accessible they are.",
        "image" => "https://ghanaremembers.com/storage/public/drc.webp",
        "tag" => "Recreation",
        "group" => "recreation"
    ]
];

// "What matters" cards. Each link opens Explore with that need already ticked (?needs=...).
$accessibilityFeatures = [
    [
        "icon" => "♿",
        "title" => "Wheelchair Access",
        "link" => "explore.php?needs=wheelchairEntrance",
        "description" => "Find information about wheelchair-friendly entrances and spaces."
    ],
    [
        "icon" => "↗",
        "title" => "Ramps",
        "link" => "explore.php?needs=ramps",
        "description" => "Explore venues with ramp access and step-free routes."
    ],
    [
        "icon" => "↕",
        "title" => "Elevators",
        "link" => "explore.php?needs=elevator",
        "description" => "Discover information about elevator availability."
    ],
    [
        "icon" => "🚻",
        "title" => "Accessible Toilets",
        "link" => "explore.php?needs=accessibleToilet",
        "description" => "Check whether accessible restroom facilities are provided."
    ],
    [
        "icon" => "🅿",
        "title" => "Accessible Parking",
        "link" => "explore.php?needs=parking",
        "description" => "Find information about designated accessible parking."
    ],
    [
        "icon" => "◎",
        "title" => "Guidance and Signage",
        "link" => "accessibility-guide.php",
        "description" => "Explore tactile guidance and Braille signage information."
    ]
];

$pageStyles = ['css/home.css'];
include 'includes/header.php';
include 'includes/navigation.php';
?>

<main>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container hero-content">

            <div class="hero-text">
                <span class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    ACCESSIBILITY STARTS WITH INFORMATION
                </span>

                <h1>
                    Find spaces that
                    <span>welcome everyone.</span>
                </h1>

                <p class="hero-description">
                    Discover venues, explore accessibility features
                    and make informed decisions before you visit.
                    Because everyone deserves to feel welcome.
                </p>

                <div class="hero-buttons">
                    <a href="explore.php" class="btn btn-primary">
                        Explore Venues <span>→</span>
                    </a>

                    <a href="#how-it-works" class="btn btn-outline">
                        How it works
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-icon">✓</span>
                    <span>Discover. Understand. Explore.</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image-wrapper">
                    <!-- Photo: Amanor kwaku, CC BY-SA 4.0, via Wikimedia Commons.
                         If it cannot load, a local photo of Kwame Nkrumah Memorial Park is used. -->
                    <img
                        src="https://upload.wikimedia.org/wikipedia/commons/b/b6/A_drone_footage_of_Accra_central%2C_Ghana.jpg"
                        alt="Aerial view of central Accra, Ghana, with streets and public buildings"
                        onerror="this.onerror=null;this.src='assets/venues/kwame-nkrumah-memorial-park.avif';"
                    >

                    <div class="floating-card floating-card-top">
                        <span class="floating-icon">♿</span>
                        <div>
                            <strong>Accessibility matters</strong>
                            <small>Information for everyone</small>
                        </div>
                    </div>

                    <div class="floating-card floating-card-bottom">
                        <span class="floating-check">✓</span>
                        <div>
                            <strong>Make informed choices</strong>
                            <small>Before you visit</small>
                        </div>
                    </div>
                </div>

                <div class="hero-decoration"></div>
                <p class="hero-credit">
                    Photo: Amanor kwaku,
                    <a href="https://commons.wikimedia.org/wiki/File:A_drone_footage_of_Accra_central,_Ghana.jpg">CC BY-SA 4.0</a>,
                    via Wikimedia Commons
                </p>
            </div>

        </div>
    </section>


    <!-- SEARCH SECTION -->
    <section class="search-section">
        <div class="container">

            <div class="search-panel">
                <div class="search-heading">
                    <span class="section-label">START EXPLORING</span>
                    <h2>Where would you like to go?</h2>
                    <p>Search for a venue and discover its accessibility information.</p>
                </div>

                <!-- GET form: the search words go into the URL, e.g. explore.php?search=ashesi -->
                <form action="explore.php" method="GET" class="venue-search">

                    <div class="search-field">
                        <label for="venue-search">Venue or place</label>
                        <div class="input-wrapper">
                            <span>⌕</span>
                            <input
                                type="search"
                                id="venue-search"
                                name="search"
                                placeholder="Enter a venue name..."
                            >
                        </div>
                    </div>

                    <div class="search-field">
                        <label for="venue-location">Location</label>
                        <div class="input-wrapper">
                            <span>⌖</span>
                            <input
                                type="text"
                                id="venue-location"
                                name="location"
                                placeholder="e.g. Accra"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary search-button">
                        Search Venues →
                    </button>

                </form>
            </div>

        </div>
    </section>


    <!-- LIVE STATS -->
    <?php if ($stats['venues'] > 0): ?>
    <section class="stats-strip" aria-label="AccessAble in numbers">
        <div class="container stats-grid">
            <p><strong><?php echo number_format($stats['venues']); ?></strong> <span>places with accessibility details</span></p>
            <p><strong><?php echo number_format($stats['reviews']); ?></strong> <span>visitor reviews</span></p>
            <p><strong><?php echo number_format($stats['campuses']); ?></strong> <span>university campuses mapped</span></p>
            <p><strong>8</strong> <span>features checked at every place</span></p>
        </div>
    </section>
    <?php endif; ?>


    <!-- FEATURED VENUES (category cards) -->
    <section class="featured-section section-padding">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">DISCOVER PLACES</span>
                    <h2>Explore spaces around you.</h2>
                    <p>
                        Start discovering different types of public spaces
                        and the accessibility information available about them.
                    </p>
                </div>

                <a href="explore.php" class="text-link">
                    Explore all venues →
                </a>
            </div>

            <div class="venue-grid">

                <?php // Loop: print one card for each item in the $featuredVenues array (top of file). ?>
                <?php foreach ($featuredVenues as $venue): ?>

                    <article class="venue-card">

                        <div class="venue-image">
                            <img
                                src="<?php echo htmlspecialchars($venue['image']); ?>"
                                alt="<?php echo htmlspecialchars($venue['alt']); ?>"
                                loading="lazy"
                            >

                            <span class="venue-category">
                                <?php echo htmlspecialchars($venue['tag']); ?>
                            </span>
                        </div>

                        <div class="venue-info">

                            <span class="venue-location">
                                ⌖ <?php echo htmlspecialchars($venue['location']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($venue['name']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($venue['description']); ?>
                            </p>

                            <div class="venue-card-bottom">
                                <span class="demo-label">
                                    Browse category
                                </span>

                                <!-- Opens that category on the Explore page -->
                                <a href="explore.php?group=<?php echo urlencode($venue['group']); ?>" class="card-link">
                                    Explore <span>→</span>
                                </a>
                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- TOP RATED FOR ACCESSIBILITY -->
    <?php if ($topRated): ?>
    <section class="top-rated-section section-padding" aria-labelledby="top-rated-heading">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">TOP RATED</span>
                    <h2 id="top-rated-heading">Top rated for accessibility.</h2>
                    <p>The highest-scoring place in each category right now.</p>
                </div>
                <a href="explore.php" class="text-link">See all venues &rarr;</a>
            </div>

            <div class="top-rated-grid">
                <?php foreach ($topRated as $v): ?>
                    <article class="top-card">
                        <div class="top-card-media">
                            <?php if ($v['image'] !== ''): ?>
                                <img src="<?php echo htmlspecialchars($v['image']); ?>" alt="" loading="lazy">
                            <?php else: ?>
                                <!-- No photo: a line drawing of this type of place -->
                                <div class="top-card-art"><?php echo categoryArt(venueArtKey($v)); ?></div>
                            <?php endif; ?>
                            <?php echo homeScoreRing((int) $v['score']); ?>
                        </div>
                        <div class="top-card-body">
                            <span class="venue-location">&#8982; <?php echo htmlspecialchars($v['location']); ?></span>
                            <h3>
                                <a href="venue-details.php?id=<?php echo (int) $v['id']; ?>">
                                    <?php echo htmlspecialchars($v['name']); ?>
                                </a>
                            </h3>
                            <p class="top-card-meta">
                                <?php echo htmlspecialchars($v['category']); ?>
                                <?php if ($v['rating'] !== null): ?>
                                    &middot; <span aria-hidden="true">&#9733;</span>
                                    <?php echo number_format((float) $v['rating'], 1); ?> / 5
                                <?php endif; ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
    <?php endif; ?>


    <!-- ACCESSIBILITY FEATURES -->
    <section class="features-section section-padding">
        <div class="container">

            <div class="centered-heading">
                <span class="section-label">WHAT MATTERS</span>
                <h2>Accessibility looks different for everyone.</h2>
                <p>
                    Explore the features that can make public spaces
                    more comfortable and accessible.
                </p>
            </div>

            <div class="features-grid">

                <?php foreach ($accessibilityFeatures as $feature): ?>

                    <!-- Each card opens Explore with that filter already ticked -->
                    <a class="feature-card" href="<?php echo htmlspecialchars($feature['link']); ?>">

                        <div class="feature-icon" aria-hidden="true">
                            <?php echo $feature['icon']; ?>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($feature['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($feature['description']); ?>
                        </p>

                        <span class="feature-link">
                            <?php echo $feature['link'] === 'accessibility-guide.php' ? 'Read the guide' : 'Find places with this'; ?>
                            <span aria-hidden="true">&rarr;</span>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- HOW IT WORKS -->
    <section class="how-section section-padding" id="how-it-works">
        <div class="container">

            <div class="centered-heading">
                <span class="section-label">SIMPLE AND INFORMATIVE</span>
                <h2>How AccessAble works.</h2>
                <p>
                    Finding useful accessibility information should
                    be straightforward.
                </p>
            </div>

            <div class="steps-grid">

                <article class="step-card">
                    <span class="step-number">01</span>
                    <div class="step-icon">⌕</div>
                    <h3>Search for a venue</h3>
                    <p>
                        Find public spaces by searching for their name,
                        location or category.
                    </p>
                </article>

                <article class="step-card">
                    <span class="step-number">02</span>
                    <div class="step-icon">◎</div>
                    <h3>Explore accessibility</h3>
                    <p>
                        Review available accessibility features,
                        venue details and visitor feedback.
                    </p>
                </article>

                <article class="step-card">
                    <span class="step-number">03</span>
                    <div class="step-icon">✓</div>
                    <h3>Make informed choices</h3>
                    <p>
                        Use the information to decide which spaces
                        best meet your needs.
                    </p>
                </article>

            </div>

        </div>
    </section>


    <!-- MISSION SECTION -->
    <section class="mission-section section-padding">
        <div class="container mission-container">

            <div class="mission-content">
                <span class="section-label">OUR PURPOSE</span>

                <h2>
                    Built for people with disabilities.
                </h2>

                <p>
                    Wheelchair users, people with limited mobility, and blind and
                    partially sighted visitors too often find out a place is not
                    accessible only when they arrive. AccessAble lets you check a
                    place against your own needs before you leave home.
                </p>

                <p>
                    We say clearly what each venue offers and what is not yet
                    verified, and by showing where access is missing we help
                    people ask venues to do better, so more places welcome everyone.
                </p>

                <a href="about.php" class="btn btn-light">
                    Learn about us →
                </a>
            </div>

            <div class="mission-visual">
                <div class="mission-circle">
                    <span>ACCESS</span>
                    <strong>FOR</strong>
                    <span>EVERYONE</span>
                    <div class="mission-symbol">♿</div>
                </div>
            </div>

        </div>
    </section>


    <!-- CALL TO ACTION -->
    <section class="cta-section">
        <div class="container cta-container">

            <div>
                <span class="section-label">YOUR NEXT VISIT STARTS HERE</span>
                <h2>Explore with confidence.</h2>
                <p>
                    Start discovering public spaces and the
                    accessibility information that matters.
                </p>
            </div>

            <a href="explore.php" class="btn btn-primary">
                Explore AccessAble →
            </a>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>