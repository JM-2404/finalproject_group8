<?php
/**
 * EXPLORE PAGE (explore.php) — browse, search and filter venues.
 *
 * One file, three "screens" chosen from the URL:
 *   explore.php                              -> SCREEN 1: the 5 category cards
 *   explore.php?group=universities           -> SCREEN 2: the university cards
 *   explore.php?group=restaurants (or a uni) -> SCREEN 3: the venue list
 * Searches from the home page arrive as explore.php?search=...&location=...
 *
 * PHP decides which screen to show and which venues to send. In SCREEN 3 the
 * venues are passed to JavaScript (js/search.js + js/filters.js), which draws
 * the cards and does the live search, filters and sorting in the browser.
 */
// Load our Explore data functions (this also loads the database connection).
require_once __DIR__ . '/includes/explore-functions.php';
require_once __DIR__ . '/includes/category-art.php';   // line drawings on the category cards

// Read by Janice's header.php: page title and extra CSS file.
$pageTitle  = "Explore Venues | AccessAble";
$pageStyles = ['css/explore.css'];

// The 5 Explore groups: key => [title, short description].
$groups = [
    'universities'  => ['Universities',   'Ashesi University and Academic City University College'],
    'restaurants'   => ['Restaurants',    'Eateries across Ghana'],
    'tourist-sites' => ['Tourist Sites',  'Heritage, nature and culture across Ghana'],
    'airports'      => ['Airports',       'Airports across Ghana'],
    'recreation'    => ['Recreation',     'Sports, leisure and activity centres'],
];

// Level 1: ?group=...   Level 2 (universities only): &parent=<university id>
$group = $_GET['group'] ?? '';
if (!isset($groups[$group])) {
    $group = '';   // SECURITY: ignore unknown groups
}
$parentId = isset($_GET['parent']) ? (int) $_GET['parent'] : 0;

// DATABASE: every venue with its features (includes/explore-functions.php).
$allVenues = getExploreVenues();

// The universities themselves = university-group venues with no parent.
// Keyed by id so we can check a chosen parent is real.
$universities = [];
foreach ($allVenues as $v) {
    if ($v['group'] === 'universities' && $v['parentId'] === null) {
        $universities[$v['id']] = $v;
    }
}

// SECURITY: a parent id from the URL is only accepted if it is a real university.
if ($group !== 'universities' || !isset($universities[$parentId])) {
    $parentId = 0;
}

// Count venues per group for the category cards.
// The university records themselves are not counted, only the venues inside them.
$counts = array_fill_keys(array_keys($groups), 0);
foreach ($allVenues as $v) {
    if ($v['group'] === 'universities' && $v['parentId'] === null) {
        continue;
    }
    if (isset($counts[$v['group']])) {
        $counts[$v['group']]++;
    }
}

// Count venues inside each university (for the two university cards).
$insideCounts = [];
foreach ($allVenues as $v) {
    if ($v['parentId'] !== null && isset($universities[$v['parentId']])) {
        $insideCounts[$v['parentId']] = ($insideCounts[$v['parentId']] ?? 0) + 1;
    }
}

// Search from the home page form: explore.php?search=...&location=...
//   one match       -> go straight to that venue
//   several matches -> list them (with filters and sorting)
//   no match        -> friendly message above the category cards
// Read the search words from the URL, trimmed and limited to 100 characters.
$searchText  = mb_substr(trim((string) ($_GET['search'] ?? '')), 0, 100);
$searchPlace = mb_substr(trim((string) ($_GET['location'] ?? '')), 0, 100);
$isSearch    = $group === '' && ($searchText !== '' || $searchPlace !== '');
$searchMatches = [];

if ($isSearch) {
    // $has() = case-insensitive "does this text contain that word?" (empty word always matches).
    $has = function (string $haystack, string $needle): bool {
        return $needle === '' || mb_stripos($haystack, $needle) !== false;
    };
    foreach ($allVenues as $v) {
        $textOk  = $has($v['name'] . ' ' . $v['parentVenue'] . ' ' . $v['category'], $searchText);
        $placeOk = $has($v['location'] . ' ' . $v['region'] . ' ' . $v['parentVenue'], $searchPlace);
        if ($textOk && $placeOk) {
            $searchMatches[] = $v;
        }
    }

    // Venues inside a campus (Cafeteria, Library...) are already listed under
    // their campus, so they only show up when their own name was searched for
    // and their campus is not in the results already.
    $matchedIds = array_column($searchMatches, 'id');
    $searchMatches = array_values(array_filter($searchMatches, function ($v) use ($searchText, $matchedIds) {
        if ($v['parentId'] === null) {
            return true;
        }
        return $searchText !== ''
            && mb_stripos($v['name'], $searchText) !== false
            && !in_array($v['parentId'], $matchedIds, true);
    }));

    // A venue whose name is exactly what was typed wins outright.
    if ($searchText !== '') {
        $exact = array_values(array_filter($searchMatches, function ($v) use ($searchText) {
            return mb_strtolower($v['name']) === mb_strtolower($searchText);
        }));
        if (count($exact) === 1) {
            $searchMatches = $exact;
        }
    }

    // Exactly one result: jump straight to that venue's page.
    if (count($searchMatches) === 1) {
        header('Location: venue-details.php?id=' . (int) $searchMatches[0]['id']);
        exit;
    }
}

// Words describing the search, e.g. "STEM" in "Accra"
$searchWords = trim(
    ($searchText !== '' ? '"' . $searchText . '"' : 'places')
    . ($searchPlace !== '' ? ' in "' . $searchPlace . '"' : '')
);

// Which screen are we on?
//   'groups'       = the 5 category cards (also shown when a search finds nothing)
//   'universities' = the 2 university cards
//   'list'         = venues with search, filters and sorting
if ($isSearch && count($searchMatches) > 1) {
    $view = 'list';
} elseif ($group === '') {
    $view = 'groups';
} elseif ($group === 'universities' && $parentId === 0) {
    $view = 'universities';
} else {
    $view = 'list';
}

// Venues to send to JavaScript (list view only).
// Each venue keeps its three-state feature statuses
// (available / unavailable / unknown); filters.js reads them.
$venuesForJs = [];
if ($view === 'list' && $isSearch) {
    $venuesForJs = $searchMatches;
} elseif ($view === 'list') {
    foreach ($allVenues as $v) {
        if ($v['group'] !== $group) {
            continue;
        }
        // For universities, keep only venues inside the chosen university.
        if ($group === 'universities' && $v['parentId'] !== $parentId) {
            continue;
        }
        $venuesForJs[] = $v;
    }
}

// Heading, text and back link for the list view.
if ($view === 'list' && $isSearch) {
    $heading  = 'Search results';
    $blurb    = $searchText !== ''
        ? count($searchMatches) . ' places match ' . $searchWords . '.'
        : count($searchMatches) . ' places in "' . $searchPlace . '".';
    $backUrl  = 'explore.php';
    $backText = 'All categories';
} elseif ($group === 'universities' && $parentId !== 0) {
    $heading  = $universities[$parentId]['name'];
    $blurb    = 'Venues at ' . $universities[$parentId]['name'];
    $backUrl  = 'explore.php?group=universities';
    $backText = 'All universities';
} elseif ($group !== '') {
    $heading  = $groups[$group][0];
    $blurb    = $groups[$group][1];
    $backUrl  = 'explore.php';
    $backText = 'All categories';
}

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="explore">

<?php
// Needs sent from the home page feature cards, e.g. explore.php?needs=ramps
$needLabels = [
    'wheelchairEntrance' => 'Wheelchair entrance', 'ramps' => 'Ramps', 'elevator' => 'Elevator',
    'accessibleToilet' => 'Accessible toilet', 'parking' => 'Accessible parking', 'wideDoors' => 'Wide doors',
];
// Keep only known need keys (array_intersect), so the URL can't inject anything.
$linkNeeds = array_values(array_intersect(
    array_map('trim', explode(',', (string) ($_GET['needs'] ?? ''))),
    array_keys($needLabels)
));
?>
<?php if ($linkNeeds): ?>
    <script>
        // Remember these needs for this visit, so the filters are ticked
        // when the user opens a category.
        try {
            sessionStorage.setItem("accessable.needs", <?= json_encode(json_encode($linkNeeds)) ?>);
        } catch (e) { }
    </script>
<?php endif; ?>

<?php if ($view === 'groups'): ?>

    <!-- SCREEN 1: the 5 category cards -->
    <?php if ($isSearch): ?>
        <!-- The search found nothing: say so, and offer to search again -->
        <section class="search-miss" role="alert" aria-labelledby="search-miss-heading">
            <h2 id="search-miss-heading">We couldn't find <?= htmlspecialchars($searchWords) ?> yet.</h2>
            <p>Check the spelling, try a shorter word, or browse the categories below.</p>
            <form action="explore.php" method="get" class="search-again">
                <label for="again-search">Venue or place</label>
                <input type="search" id="again-search" name="search" value="<?= htmlspecialchars($searchText) ?>" placeholder="e.g. Kotoka">
                <label for="again-location">Location</label>
                <input type="text" id="again-location" name="location" value="<?= htmlspecialchars($searchPlace) ?>" placeholder="e.g. Accra">
                <button type="submit" class="btn btn-primary">Search again</button>
            </form>
        </section>
    <?php endif; ?>

    <h1>Explore Venues</h1>
    <p>
        Choose a category to see venues across Ghana and check their
        accessibility information before visiting.
    </p>
    <?php if ($linkNeeds): ?>
        <p class="needs-note" role="status">
            <span aria-hidden="true">&#10003;</span>
            Filter ticked: <strong><?= htmlspecialchars(implode(', ', array_map(fn($k) => $needLabels[$k], $linkNeeds))) ?></strong>.
            Choose a category to see which places have it.
        </p>
    <?php endif; ?>

    <div class="category-grid">
        <?php foreach ($groups as $key => [$title, $text]): ?>
            <a class="category-card" href="explore.php?group=<?= urlencode($key) ?>">
                <?= categoryArt($key) ?>
                <h2><?= htmlspecialchars($title) ?></h2>
                <p><?= htmlspecialchars($text) ?></p>
                <!-- Universities has 2 cards inside it, so show that instead of a venue count -->
                <span>
                    <?= $key === 'universities'
                        ? count($universities) . ' universities'
                        : (int) $counts[$key] . ' venues' ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

<?php elseif ($view === 'universities'): ?>

    <!-- SCREEN 2: one card per university -->
    <p><a href="explore.php">&larr; All categories</a></p>
    <h1>Universities</h1>
    <p>Choose a university to see the buildings and facilities inside it.</p>

    <div class="uni-grid">
        <?php foreach ($universities as $u): ?>
            <a class="uni-card"
               href="explore.php?group=universities&amp;parent=<?= (int) $u['id'] ?>">
                <!-- Badge: first two letters of the university name (decoration only) -->
                <?php if (!empty($u['image'])): ?>
    <img
        class="uni-image"
        src="<?= htmlspecialchars($u['image']) ?>"
        alt="<?= htmlspecialchars($u['name']) ?>"
        loading="lazy"
    >
<?php else: ?>
    <span class="uni-badge" aria-hidden="true">
        <?= htmlspecialchars(strtoupper(mb_substr($u['name'], 0, 2))) ?>
    </span>
<?php endif; ?>
                <span class="uni-body">
                    <span class="uni-name"><?= htmlspecialchars($u['name']) ?></span>
                    <span class="uni-place"><?= htmlspecialchars($u['location']) ?></span>
                    <span class="uni-count"><?= (int) ($insideCounts[$u['id']] ?? 0) ?> venues to explore</span>
                </span>
                <span class="uni-arrow" aria-hidden="true">&rarr;</span>
            </a>
        <?php endforeach; ?>
    </div>

<?php else: ?>

    <!-- SCREEN 3: venues with search, filters and sorting -->
    <p><a href="<?= $backUrl ?>">&larr; <?= htmlspecialchars($backText) ?></a></p>
    <h1><?= htmlspecialchars($heading) ?></h1>
    <p><?= htmlspecialchars($blurb) ?></p>
        <p class="demo-note">Accessibility details shown here are demonstration data for this prototype and have not been verified by the venues.</p>

    <!-- Live search box + sort + outcome dropdowns. js/search.js listens to these. -->
    <section class="search-bar">
        <label for="search-input">Search venues</label>
        <input type="text" id="search-input" placeholder="Search by name, location or category">

        <label for="sort-select">Sort by</label>
        <select id="sort-select">
            <option value="score">Accessibility score</option>
            <option value="rating">Rating</option>
            <option value="name">A to Z</option>
        </select>

        <!-- Show only one outcome (works once the user ticks a feature) -->
                 <label for="outcome-filter">Show</label>
        <select id="outcome-filter">
            <option value="all">All venues</option>
            <option value="met">Meets your needs</option>
            <option value="unverified">Not yet verified</option>
            <option value="not-met">Does not meet your needs</option>
        </select>
    </section>

    <div class="explore-layout">
        <!-- Checkbox values must match feature_key values in the database -->
        <aside class="filters">
            <h2>Accessibility filters</h2>
            <label><input type="checkbox" value="wheelchairEntrance"> Wheelchair entrance</label>
            <label><input type="checkbox" value="ramps"> Ramps</label>
            <label><input type="checkbox" value="elevator"> Elevator</label>
            <label><input type="checkbox" value="accessibleToilet"> Accessible toilet</label>
            <label><input type="checkbox" value="parking"> Accessible parking</label>
            <label><input type="checkbox" value="wideDoors"> Wide doors</label>
            <button type="button" id="clear-filters">Clear filters</button>
        </aside>

        <section class="results">
            <p id="result-count" aria-live="polite"></p>
            <!-- Empty on purpose: js/search.js fills it with venue cards -->
            <div id="venue-list"></div>
        </section>
    </div>

    <script>
        // PHP hands the venues to JavaScript as JSON. The HEX flags stop special
        // characters in venue text from breaking out of the script tag.
        const venues = <?= json_encode($venuesForJs, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        // Needs saved to the logged-in user's account. They pre-tick the filters
        // when the user has not ticked anything yet in this visit.
        const savedNeeds = <?= json_encode(isLoggedIn() ? getUserPreferences(currentUserId()) : [], JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        // Line drawings shown on a venue card that has no photo: one per type of
        // place (library, housing...) and one per group as the fallback.
        <?php $artKeys = array_merge(array_keys($groups), ['library', 'lecture', 'lab', 'innovation', 'amphitheatre', 'dining', 'housing', 'sports']); ?>
        const categoryArtSvg = <?= json_encode(array_combine($artKeys, array_map('categoryArt', $artKeys)), JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <!-- Order matters: filters.js first, because search.js uses its functions -->
    <script src="js/filters.js"></script>
    <script src="js/search.js"></script>

<?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>