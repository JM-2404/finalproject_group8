<?php
/**
 * VENUE PAGE (Josh)
 * Shows one venue: photo background, history, what it offers, photo gallery,
 * YouTube video, accessibility checklist and "Know before you go".
 * Everything comes from the database. Anything missing is simply left out.
 *
 * URL: venue-details.php?id=5   (the id says which venue to show)
 *
 * Layout of this file:
 *   1. PHP: find the venue, handle the Save / Report / Save-needs forms (POST)
 *   2. PHP: load extra data (content, gallery, features, reviews, hours, map)
 *   3. PHP: work out the "does this match my needs?" result and the score ring
 *   4. HTML: print every section of the page
 *   5. Small JavaScript at the bottom (gallery + copy link)
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/opening-hours.php';
require_once __DIR__ . '/includes/venue-location.php';

// (int) turns the id from the URL into a whole number (anything else becomes 0).
$id = (int) ($_GET['id'] ?? 0);

// Find the venue (with score, rating and review count) using Member 4's shared function.
$venue     = null;
$allVenues = getAllVenues();
foreach ($allVenues as $row) {
    if ((int) $row['id'] === $id) {
        $venue = $row;
        break;
    }
}
if (!$venue) {
    setFlash('error', 'That venue could not be found.');
    redirect('explore.php');
}

$db = getDB();

/* ---------------------------------------------------------------------
 * FORM ACTIONS ON THIS PAGE (POST + CSRF, logged-in users only)
 *   toggle_favourite  save or unsave the venue
 *   report            "Something wrong?" report for the admins
 * ------------------------------------------------------------------- */
$reportReasons = [
    'incorrect_feature' => 'An accessibility feature is wrong',
    'wrong_details'     => 'The address, hours or other details are wrong',
    'closed'            => 'This place has closed',
    'other'             => 'Something else',
];
$postAction = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['action'] ?? '') : '';

if ($postAction === 'toggle_favourite' || $postAction === 'report') {
    $back = 'venue-details.php?id=' . $id;
    requirePostWithCsrf($back);
    if (!isLoggedIn()) {
        setFlash('info', 'Please log in first.');
        redirect('login.php');
    }

    // SAVE / UNSAVE: if already saved remove it, otherwise add it (favourites table).
    if ($postAction === 'toggle_favourite') {
        if (isFavourite(currentUserId(), $id)) {
            removeFavourite(currentUserId(), $id);
            setFlash('success', $venue['name'] . ' was removed from your saved places.');
        } else {
            addFavourite(currentUserId(), $id);
            setFlash('success', $venue['name'] . ' was added to your saved places.');
        }
        redirect($back);
    }

    // REPORT: validate the reason (must be one of $reportReasons) and the details length.
    $reason  = (string) ($_POST['reason'] ?? '');
    $details = trim((string) ($_POST['details'] ?? ''));
    if (!isset($reportReasons[$reason])) {
        setFlash('error', 'Please choose what is wrong.');
        redirect($back . '#report');
    }
    if (mb_strlen($details) > 1000) {
        setFlash('error', 'Please keep the details under 1000 characters.');
        redirect($back . '#report');
    }
    // One open report per person, venue and reason is enough.
    $stmt = $db->prepare("SELECT 1 FROM reports WHERE venue_id = ? AND user_id = ? AND reason = ? AND status = 'open'");
    $stmt->execute([$id, currentUserId(), $reason]);
    // DATABASE: only insert if there is no open report like this already.
    if (!$stmt->fetchColumn()) {
        $db->prepare('INSERT INTO reports (venue_id, user_id, reason, details) VALUES (?, ?, ?, ?)')
           ->execute([$id, currentUserId(), $reason, $details !== '' ? $details : null]);
    }
    setFlash('success', 'Thank you. Your report was sent to the AccessAble team, who will check it. You can follow it under My reports.');
    redirect($back);
}

$isSaved = isLoggedIn() && isFavourite(currentUserId(), $id);

// Extra venue details that getAllVenues() does not return.
$stmt = $db->prepare('SELECT website, region, description, opening_hours, phone, contact_email FROM venues WHERE id = :id');
$stmt->execute(['id' => $id]);
$extra = $stmt->fetch() ?: [];

// Page content: history, what it offers, background photo, video.
$stmt = $db->prepare('SELECT history, offerings, hero_image, hero_credit, youtube_id, tiktok_url
                        FROM venue_content WHERE venue_id = :id');
                        
$stmt->execute(['id' => $id]);
$content = $stmt->fetch() ?: [];

// Gallery photos. Only files that really exist are used.
$stmt = $db->prepare('SELECT image_path, caption, credit FROM venue_images
                       WHERE venue_id = :id ORDER BY sort_order, id');
$stmt->execute(['id' => $id]);
$gallery = array_values(array_filter(
    $stmt->fetchAll(),
    fn($g) => is_file(__DIR__ . '/' . $g['image_path'])
));
$galleryForJs = [];
foreach ($gallery as $n => $g) {
    $galleryForJs[] = [
        'src'     => $g['image_path'],
        'alt'     => $g['caption'] ?: ($venue['name'] . ' photo ' . ($n + 1)),
        'caption' => (string) $g['caption'],
        'credit'  => (string) $g['credit'],
    ];
}

// Background photo (only if the file exists). It becomes a CSS variable
// that venue.css uses as the background of the whole page.
$hero = (string) ($content['hero_image'] ?? '');
if ($hero === '' || !is_file(__DIR__ . '/' . $hero)) {
    $hero = '';
}
$heroStyle = $hero !== ''
    ? "--place-bg: url('/" . e(ltrim($hero, '/')) . "');"
    : '';


// YouTube: only a real 11-character video id is accepted.
$youtubeId = (string) ($content['youtube_id'] ?? '');
if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $youtubeId)) {
    $youtubeId = '';
}

// TikTok: get the saved video URL.
$tiktokUrl = (string) ($content['tiktok_url'] ?? '');

// Only accept valid TikTok video URLs.
if (!preg_match(
    '/^https:\/\/www\.tiktok\.com\/@[\w.]+\/video\/\d+$/',
    $tiktokUrl
)) {
    $tiktokUrl = '';
}

// Every feature and its status. A missing record counts as UNKNOWN, never unavailable.
// DATABASE: LEFT JOIN keeps every feature even when this venue has no row for it.
$stmt = $db->prepare(
    "SELECT f.feature_key, f.name, f.description, f.icon,
            COALESCE(vf.status, 'unknown') AS status, vf.notes, vf.updated_at
       FROM features f
  LEFT JOIN venue_features vf ON vf.feature_id = f.id AND vf.venue_id = :id
   ORDER BY f.sort_order, f.name"
);
$stmt->execute(['id' => $id]);
$features = $stmt->fetchAll();

// Sort the features into three lists by status.
$byStatus = ['available' => [], 'unavailable' => [], 'unknown' => []];
$hasDemo  = false;
foreach ($features as $f) {
    $status = isset($byStatus[$f['status']]) ? $f['status'] : 'unknown';
    $byStatus[$status][] = $f;
    if (stripos((string) $f['notes'], 'demonstration') !== false) {
        $hasDemo = true;
    }
}

// Symbol + words for each status (meaning is never shown by colour alone).
$statusInfo = [
    'available'   => ['✓', 'Available'],
    'unavailable' => ['✗', 'Not available'],
    'unknown'     => ['?', 'Not yet verified'],
];

// Keys of features that are not confirmed, used by the "Send a request" link.
$notConfirmed = array_merge(
    array_column($byStatus['unavailable'], 'feature_key'),
    array_column($byStatus['unknown'], 'feature_key')
);

/* ---------------------------------------------------------------------
 * "DOES THIS PLACE MATCH MY NEEDS?" BANNER
 * The needs come from, in this order:
 *   1. ?needs=ramps,elevator   (the filters the user ticked on Explore,
 *                               or the "Check this place" form below)
 *   2. the needs saved to the user's account (user_preferences)
 * Only real feature keys are accepted.
 * ------------------------------------------------------------------- */
$featureByKey = array_column($features, null, 'feature_key');
$validKeys    = array_keys($featureByKey);

// Save the needs to the user's account (logged-in users, POST + CSRF).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_needs') {
    $back = 'venue-details.php?id=' . $id;
    requirePostWithCsrf($back);
    if (!isLoggedIn()) {
        setFlash('info', 'Please log in to save your needs.');
        redirect('login.php');
    }
    // Keep only real feature keys, then save them to user_preferences.
    $posted = array_filter((array) ($_POST['needs'] ?? []), 'is_string');
    $keys   = array_values(array_intersect($posted, $validKeys));
    saveUserPreferences(currentUserId(), $keys);
    setFlash('success', 'Your needs are saved. Every venue page will now check them for you.');
    redirect($back . ($keys ? '&needs=' . urlencode(implode(',', $keys)) : ''));
}

$needsSource = '';   // 'chosen' | 'saved' | ''
$needs       = [];
$savedNeeds  = isLoggedIn() ? getUserPreferences(currentUserId()) : [];

if (isset($_GET['needs'])) {
    $raw   = is_array($_GET['needs']) ? $_GET['needs'] : explode(',', (string) $_GET['needs']);
    $raw   = array_map('trim', array_filter($raw, 'is_string'));
    $needs = array_values(array_intersect($validKeys, $raw));   // keeps the feature order
    $needsSource = $needs ? 'chosen' : '';
} elseif ($savedNeeds) {
    $needs = array_values(array_intersect($validKeys, $savedNeeds));
    $needsSource = $needs ? 'saved' : '';
}

// Same three rules as the Explore filters (js/filters.js).
$needMet = $needMissing = $needUnknown = [];
foreach ($needs as $key) {
    $status = $featureByKey[$key]['status'];
    if ($status === 'available') {
        $needMet[] = $key;
    } elseif ($status === 'unavailable') {
        $needMissing[] = $key;
    } else {
        $needUnknown[] = $key;
    }
}
// Overall result: any missing -> not met; any unknown -> unverified; else met.
if (!$needs) {
    $needOutcome = 'none';
} elseif ($needMissing) {
    $needOutcome = 'not-met';
} elseif ($needUnknown) {
    $needOutcome = 'unverified';
} else {
    $needOutcome = 'met';
}

$needName  = fn($key) => $featureByKey[$key]['name'];
$nameList  = fn(array $keys) => implode(', ', array_map($needName, $keys));
$needTotal = count($needs);

// One clear sentence for the result. Symbols and words, never colour alone.
$needHeadline = [
    'met'        => ['✓', $needTotal === 1
                        ? 'This place has what you need'
                        : 'This place has ' . ($needTotal === 2 ? 'both' : 'all ' . $needTotal) . ' things you need'],
    'unverified' => ['?', count($needMet) . ' of your ' . $needTotal . ' needs '
                        . (count($needMet) === 1 ? 'is' : 'are') . ' confirmed. '
                        . $nameList($needUnknown) . ' ' . (count($needUnknown) === 1 ? 'is' : 'are')
                        . ' not yet verified'],
    'not-met'    => ['✗', $nameList($needMissing) . ' ' . (count($needMissing) === 1 ? 'is' : 'are')
                        . ' not available here'],
][$needOutcome] ?? null;

// Show "Save these as my needs" when the chosen needs differ from the saved ones.
$sortedSaved = $savedNeeds;
$sortedNeeds = $needs;
sort($sortedSaved);
sort($sortedNeeds);
$canSaveNeeds = isLoggedIn() && $needsSource === 'chosen' && $sortedNeeds !== $sortedSaved;

/* Score ring (an SVG circle) and its colour band. */
$score       = (int) $venue['accessibility_score'];
$ringLength  = round(2 * M_PI * 52, 2);                        // circumference for r = 52
$ringOffset  = round($ringLength * (1 - max(0, min(100, $score)) / 100), 2);
$scoreBand   = $score >= 70 ? 'high' : ($score >= 50 ? 'mid' : 'low');
$scoreLabel  = function_exists('getScoreLabel') ? getScoreLabel($score) : '';

/* Features grouped by the kind of need they serve. Unlisted keys go to "Other". */
$featureGroups = [
    'arrive'     => ['title' => 'Getting there',          'icon' => '🅿', 'keys' => ['parking']],
    'move'       => ['title' => 'Getting in and around',  'icon' => '♿', 'keys' => ['wheelchairEntrance', 'ramps', 'elevator', 'wideDoors']],
    'facilities' => ['title' => 'Facilities',             'icon' => '🚻', 'keys' => ['accessibleToilet']],
    'vision'     => ['title' => 'Vision support',         'icon' => '◎', 'keys' => ['tactileGuidance', 'brailleSignage']],
    'other'      => ['title' => 'Other',                  'icon' => '•', 'keys' => []],
];
$groupOfKey = [];
foreach ($featureGroups as $gk => $g) {
    foreach ($g['keys'] as $k) {
        $groupOfKey[$k] = $gk;
    }
    $featureGroups[$gk]['items']     = [];
    $featureGroups[$gk]['confirmed'] = 0;
}
foreach ($features as $f) {
    $gk = $groupOfKey[$f['feature_key']] ?? 'other';
    $featureGroups[$gk]['items'][] = $f;
    if ($f['status'] === 'available') {
        $featureGroups[$gk]['confirmed']++;
    }
}

/* Reviews (approved only) with averages and the 5-to-1 star spread. */
$reviewData   = getVenueReviews($id);   // DATABASE: see includes/functions.php
$reviews      = $reviewData['reviews'];
$reviewCount  = $reviewData['count'];
$ratingWords  = [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very good', 5 => 'Excellent'];
$reviewsShown = 4;   // the rest sit behind "Show all reviews"
$myUserId     = isLoggedIn() ? (int) currentUserId() : 0;
$hasMyReview  = $myUserId && in_array($myUserId, array_map('intval', array_column($reviews, 'user_id')), true);

// Privacy: show "Elvis A." instead of a reviewer's full name.
$shortName = function (string $full): string {
    $parts = preg_split('/\s+/', trim($full)) ?: [];
    $first = $parts[0] ?? 'Visitor';
    $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) . '.' : '';
    return trim($first . ' ' . $last);
};
$initials = function (string $full): string {
    $parts = preg_split('/\s+/', trim($full)) ?: [];
    $out = mb_substr($parts[0] ?? '?', 0, 1);
    if (count($parts) > 1) {
        $out .= mb_substr(end($parts), 0, 1);
    }
    return mb_strtoupper($out);
};

/* Opening hours, read in Ghana time. */
$hoursText  = trim((string) ($extra['opening_hours'] ?? ''));
$hoursWeek  = parseOpeningHours($hoursText);   // see includes/opening-hours.php
$ghanaNow   = new DateTimeImmutable('now', new DateTimeZone('Africa/Accra'));
$hoursState = $hoursWeek ? openingStatus($hoursWeek, $ghanaNow) : null;
$todayNum   = (int) $ghanaNow->format('N');
$phone      = trim((string) ($extra['phone'] ?? ''));
$venueEmail = filter_var($extra['contact_email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';

/* Location: the venue's own coordinates, or else its parent's (e.g. the campus). */
$loc           = venueLocation($venue, $allVenues);
$mapIsParent   = $loc['usesParent'];
$mapEmbedUrl   = $loc['mapEmbedUrl'];
$mapLargeUrl   = $loc['mapLargeUrl'];
$directionsUrl = $loc['directionsUrl'];

/* Other places on the same campus (or, for a campus, the places inside it). */
$campusId    = $venue['parent_id'] !== null ? (int) $venue['parent_id'] : (int) $venue['id'];
$campusName  = $venue['parent_id'] !== null ? ($venue['parent_name'] ?? '') : $venue['name'];
$campusPlaces = array_values(array_filter($allVenues, fn($v) =>
    (int) $v['id'] !== (int) $venue['id']
    && $v['parent_id'] !== null && (int) $v['parent_id'] === $campusId));
usort($campusPlaces, fn($a, $b) => (int) $b['accessibility_score'] <=> (int) $a['accessibility_score']);
$campusPlaces = array_slice($campusPlaces, 0, 8);
$needsQuery   = $needsSource === 'chosen' ? '&needs=' . urlencode(implode(',', $needs)) : '';

/* "Send directions to your phone": free links, no account or SMS gateway needed.
   Each one opens an app on the visitor's own device with the message filled in. */
$shareText  = 'Directions to ' . $venue['name']
            . (!empty($venue['parent_name']) ? ' (' . $venue['parent_name'] . ')' : '')
            . ': ' . $directionsUrl;
$shareLinks = [
    'whatsapp' => 'https://wa.me/?text=' . rawurlencode($shareText),
    'sms'      => 'sms:?&body=' . rawurlencode($shareText),
];

$isRestaurant = ($venue['category_slug'] ?? '') === 'restaurant';
$offerLabel   = $isRestaurant ? 'Type of food' : 'What it offers';
$website      = (string) ($extra['website'] ?? '');
if (!preg_match('#^https?://#i', $website)) {
    $website = '';
}

$pageTitle  = $venue['name'] . ' | AccessAble';
$pageStyles = ['css/explore.css', 'css/venue.css'];

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="place" style="<?= $heroStyle ?>">

    <!-- Title area (the photo is the background of the whole page) -->
    <section class="place-hero">
        <div class="place-wrap place-hero-inner">
            <p><a class="place-back" href="explore.php">&larr; Back to Explore</a></p>
            <h1><?= e($venue['name']) ?></h1>
            <p class="place-sub">
                <?php if (!empty($venue['parent_name'])): ?>
                    Part of <?= e($venue['parent_name']) ?> &middot;
                <?php endif; ?>
                <?= e($venue['city']) ?><?= !empty($extra['region']) ? ', ' . e($extra['region']) : '' ?>
            </p>
            <p class="place-pills">
                <span class="pill"><?= e($venue['category_name'] ?? '') ?></span>
                <span class="pill">Accessibility score: <?= $score ?>/100</span>
                <a class="pill pill-link" href="#reviews">
                    Rating: <?= $venue['avg_rating'] !== null ? e($venue['avg_rating']) . '/5 from ' . $reviewCount . ' ' . ($reviewCount === 1 ? 'review' : 'reviews') : 'no reviews yet' ?>
                </a>
            </p>
            <div class="place-hero-actions">
                <?php // SAVE button (logged-in users): posts back to this page with action=toggle_favourite. ?>
                <?php if (isLoggedIn()): ?>
                    <form method="post" action="venue-details.php?id=<?= (int) $venue['id'] ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="toggle_favourite">
                        <button type="submit" class="save-btn<?= $isSaved ? ' is-saved' : '' ?>" aria-pressed="<?= $isSaved ? 'true' : 'false' ?>">
                            <span aria-hidden="true"><?= $isSaved ? '♥' : '♡' ?></span>
                            <?= $isSaved ? 'Saved' : 'Save this place' ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a class="save-btn" href="login.php"><span aria-hidden="true">♡</span> Log in to save this place</a>
                <?php endif; ?>
                <a class="save-btn" href="<?= e($directionsUrl) ?>" target="_blank" rel="noopener">
                    <span aria-hidden="true">➜</span> Get directions<span class="sr-only"> (opens in a new tab)</span></a>
            </div>
            <?php if ($hero !== '' && !empty($content['hero_credit'])): ?>
                <p class="place-credit"><?= e($content['hero_credit']) ?></p>
            <?php endif; ?>
        </div>
    </section>

    <div class="place-wrap">

        <?php displayFlash(); ?>

        <!-- Does this place match my needs? -->
        <section class="place-section needs-banner needs-<?= e($needOutcome) ?>" aria-labelledby="needs-heading">
            <?php if ($needOutcome === 'none'): ?>
                <h2 id="needs-heading">Will this place work for you?</h2>
                <p>Tick what you need and we will check it against what is recorded for <?= e($venue['name']) ?>.</p>
            <?php else: ?>
                <h2 id="needs-heading" class="needs-kicker">Your needs at this place</h2>
                <div class="needs-result">
                    <span class="needs-symbol" aria-hidden="true"><?= $needHeadline[0] ?></span>
                    <p class="needs-headline"><?= e($needHeadline[1]) ?>.</p>
                </div>

                <ul class="needs-list">
                    <?php foreach ($needs as $key): ?>
                        <?php
                            $status = $featureByKey[$key]['status'];
                            $status = isset($statusInfo[$status]) ? $status : 'unknown';
                            [$symbol, $word] = $statusInfo[$status];
                        ?>
                        <li class="need need-<?= e($status) ?>">
                            <span class="need-symbol" aria-hidden="true"><?= $symbol ?></span>
                            <?= e($featureByKey[$key]['name']) ?><span class="sr-only">: <?= e($word) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="needs-source">
                    <?= $needsSource === 'saved'
                        ? 'Based on the needs saved to your account.'
                        : 'Based on the needs you chose.' ?>
                    <?php if ($needOutcome === 'unverified'): ?>
                        Please check with the venue before you visit.
                    <?php endif; ?>
                </p>

                <div class="needs-actions">
                    <?php if ($needMissing || $needUnknown): ?>
                        <a class="request-link"
                           href="send-request.php?venue_id=<?= (int) $venue['id'] ?>&amp;features=<?= urlencode(implode(',', array_merge($needMissing, $needUnknown))) ?>">
                            Ask the venue about <?= e($nameList(array_merge($needMissing, $needUnknown))) ?></a>
                    <?php endif; ?>
                    <?php if ($canSaveNeeds): ?>
                        <form method="post" action="venue-details.php?id=<?= (int) $venue['id'] ?>" class="needs-save">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="save_needs">
                            <?php foreach ($needs as $key): ?>
                                <input type="hidden" name="needs[]" value="<?= e($key) ?>">
                            <?php endforeach; ?>
                            <button type="submit" class="request-link">Save these as my needs</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Choose or change needs. A plain GET form, so it works without JavaScript. -->
            <details class="needs-picker" <?= $needOutcome === 'none' ? 'open' : '' ?>>
                <summary><?= $needOutcome === 'none' ? 'Choose what you need' : 'Change what you need' ?></summary>
                <form method="get" action="venue-details.php">
                    <input type="hidden" name="id" value="<?= (int) $venue['id'] ?>">
                    <fieldset>
                        <legend class="sr-only">Accessibility features you need</legend>
                        <div class="needs-options">
                            <?php foreach ($features as $f): ?>
                                <label>
                                    <input type="checkbox" name="needs[]" value="<?= e($f['feature_key']) ?>"
                                        <?= in_array($f['feature_key'], $needs, true) ? 'checked' : '' ?>>
                                    <?= e($f['name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <button type="submit" class="request-link">Check this place</button>
                </form>
                <?php if (!isLoggedIn()): ?>
                    <p class="needs-source"><a href="login.php">Log in</a> to save your needs so every venue checks them for you.</p>
                <?php endif; ?>
            </details>
        </section>

        <!-- About: history and what it offers -->
        <section class="place-section" aria-labelledby="about-heading">
            <h2 id="about-heading">About this place</h2>
            <?php if (!empty($content['history'])): ?>
                <p><?= nl2br(e($content['history'])) ?></p>
            <?php elseif (!empty($extra['description'])): ?>
                <p><?= nl2br(e($extra['description'])) ?></p>
            <?php else: ?>
                <p>The history of this place has not been added yet.</p>
            <?php endif; ?>

            <?php if (!empty($content['offerings'])): ?>
                <p><strong><?= e($offerLabel) ?>:</strong> <?= e($content['offerings']) ?></p>
            <?php endif; ?>

            <?php if (!empty($venue['address'])): ?>
                <p><strong>Address:</strong> <?= e($venue['address']) ?></p>
            <?php endif; ?>
            <?php if ($website !== ''): ?>
                <p><a href="<?= e($website) ?>" target="_blank" rel="noopener">Visit the official website</a></p>
            <?php endif; ?>
        </section>

        <!-- Opening hours and contact -->
        <?php if ($hoursText !== '' || $phone !== '' || $venueEmail !== ''): ?>
        <section class="place-section hours" aria-labelledby="hours-heading">
            <h2 id="hours-heading">Opening hours</h2>

            <?php if ($hoursState): ?>
                <?php $hoursClass = $hoursState['open'] === true ? 'open' : ($hoursState['open'] === false ? 'closed' : 'unknown'); ?>
                <p class="hours-now hours-<?= $hoursClass ?>">
                    <span class="hours-dot" aria-hidden="true"><?= $hoursClass === 'open' ? '●' : ($hoursClass === 'closed' ? '○' : '?') ?></span>
                    <?= e($hoursState['text']) ?>
                </p>
            <?php endif; ?>

            <?php if ($hoursWeek): ?>
                <table class="hours-table">
                    <caption class="sr-only">Opening hours for each day, in Ghana time</caption>
                    <tbody>
                        <?php foreach (OH_DAY_NAMES as $n => $dayName): ?>
                            <tr<?= $n === $todayNum ? ' class="hours-today"' : '' ?>>
                                <th scope="row">
                                    <?= e($dayName) ?>
                                    <?php if ($n === $todayNum): ?><span class="need-tag">Today</span><?php endif; ?>
                                </th>
                                <td><?= e(formatDayHours($hoursWeek[$n])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($hoursText !== ''): ?>
                <p><?= e($hoursText) ?></p>
            <?php endif; ?>

            <?php if ($phone !== '' || $venueEmail !== ''): ?>
                <p class="hours-contact">
                    <?php if ($phone !== ''): ?>
                        <span>Phone: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></span>
                    <?php endif; ?>
                    <?php if ($venueEmail !== ''): ?>
                        <span>Email: <a href="mailto:<?= e($venueEmail) ?>"><?= e($venueEmail) ?></a></span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ($hoursText !== ''): ?>
                <p class="place-note">Times are in Ghana time. Hours can change on public holidays and during university breaks, so call ahead if your visit depends on it.</p>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <!-- Location and directions -->
        <section class="place-section location" id="location" aria-labelledby="location-heading">
            <h2 id="location-heading">Location</h2>
            <?php if ($mapEmbedUrl !== ''): ?>
                <div class="map-frame">
                    <iframe src="<?= e($mapEmbedUrl) ?>"
                            title="Map showing <?= e($mapIsParent ? $campusName : $venue['name']) ?>"
                            loading="lazy" referrerpolicy="no-referrer"></iframe>
                </div>
                <?php if ($mapIsParent): ?>
                    <p class="place-note">The pin shows <?= e($campusName) ?>. <?= e($venue['name']) ?> is on this campus.</p>
                <?php endif; ?>
            <?php endif; ?>
            <p class="location-address">
                <strong><?= e($venue['name']) ?></strong><br>
                <?= e($venue['address'] ?? '') ?><?= !empty($venue['city']) && ($venue['address'] ?? '') !== $venue['city'] ? ', ' . e($venue['city']) : '' ?>
            </p>
            <p class="place-actions">
                <a class="request-link" href="<?= e($directionsUrl) ?>" target="_blank" rel="noopener">
                    Get directions in Google Maps<span class="sr-only"> (opens in a new tab)</span></a>
                <?php if ($mapLargeUrl !== ''): ?>
                    <a class="request-link" href="<?= e($mapLargeUrl) ?>" target="_blank" rel="noopener">
                        View larger map<span class="sr-only"> (opens in a new tab)</span></a>
                <?php endif; ?>
            </p>

            <div class="share-box">
                <h3 id="share-heading">Send the directions to your phone</h3>
                <p class="place-note">No Google sign-in needed. Each option opens an app on your device with the directions link ready to send.</p>
                <ul class="share-list" aria-labelledby="share-heading">
                    <li><a class="share-link" href="<?= e($shareLinks['whatsapp']) ?>" target="_blank" rel="noopener">
                        <span aria-hidden="true">💬</span> WhatsApp<span class="sr-only"> (opens in a new tab)</span></a></li>
                    <li><a class="share-link" href="<?= e($shareLinks['sms']) ?>">
                        <span aria-hidden="true">📱</span> Text message (SMS)</a></li>
                    <li><button type="button" class="share-link" id="copy-directions"
                                data-link="<?= e($directionsUrl) ?>" hidden>
                        <span aria-hidden="true">🔗</span> Copy link</button></li>
                </ul>
                <p class="share-status" id="copy-status" role="status"></p>

            </div>
        </section>

        <!-- Photo gallery with arrows -->
        <?php if ($galleryForJs): ?>
        <section class="place-section" aria-labelledby="gallery-heading">
            <h2 id="gallery-heading">Photos</h2>
            <div class="gallery" role="group" aria-roledescription="carousel" aria-label="Photos of <?= e($venue['name']) ?>">
                <button type="button" class="gallery-btn" id="gallery-prev" aria-label="Previous photo">&larr;</button>
                <figure class="gallery-frame">
                    <img id="gallery-image" src="<?= e($galleryForJs[0]['src']) ?>" alt="<?= e($galleryForJs[0]['alt']) ?>">
                    <figcaption id="gallery-caption"></figcaption>
                </figure>
                <button type="button" class="gallery-btn" id="gallery-next" aria-label="Next photo">&rarr;</button>
            </div>
            <p class="gallery-count" id="gallery-count" aria-live="polite"></p>
        </section>
        <?php endif; ?>

        <!-- YouTube video -->
        <?php if ($youtubeId !== ''): ?>
        <section class="place-section" aria-labelledby="video-heading">
            <h2 id="video-heading">See the place</h2>
            <div class="video-frame">
                <iframe src="https://www.youtube-nocookie.com/embed/<?= e($youtubeId) ?>"
                        title="Video of <?= e($venue['name']) ?>"
                        loading="lazy"
                        allow="encrypted-media; picture-in-picture; fullscreen"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen></iframe>
            </div>
        </section>
        <?php endif; ?>

        <!-- TikTok video -->
<?php if ($tiktokUrl !== ''): ?>
<section class="place-section" aria-labelledby="tiktok-heading">
    <h2 id="tiktok-heading">Watch on TikTok</h2>
    <blockquote class="tiktok-embed"
                cite="<?= e($tiktokUrl) ?>"
                data-video-id="<?= e(basename($tiktokUrl)) ?>">
        <section></section>
    </blockquote>
    <script async src="https://www.tiktok.com/embed.js"></script>
</section>
<?php endif; ?>

        <!-- Accessibility: score ring, breakdown bar and features grouped by need -->
        <section class="place-section" aria-labelledby="access-heading">
            <h2 id="access-heading">Accessibility</h2>

            <div class="score-panel">
                <!-- The ring is decoration; the same numbers are written out as text beside it. -->
                <svg class="score-ring score-<?= e($scoreBand) ?>" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
                    <circle class="ring-track" cx="60" cy="60" r="52"></circle>
                    <circle class="ring-value" cx="60" cy="60" r="52"
                            stroke-dasharray="<?= $ringLength ?>"
                            stroke-dashoffset="<?= $ringOffset ?>"></circle>
                    <text x="60" y="58" class="ring-number"><?= $score ?></text>
                    <text x="60" y="78" class="ring-out-of">/ 100</text>
                </svg>

                <div class="score-summary">
                    <p class="score-line">
                        <strong>Accessibility score <?= $score ?> out of 100</strong>
                        <span class="score-label">(<?= e($scoreLabel) ?>)</span>
                    </p>

                    <div class="breakdown-bar" aria-hidden="true">
                        <?php foreach (['available', 'unavailable', 'unknown'] as $st): ?>
                            <?php if ($byStatus[$st]): ?>
                                <span class="bar-part bar-<?= $st ?>"
                                      style="flex-grow: <?= count($byStatus[$st]) ?>"></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <ul class="breakdown-legend">
                        <li class="legend-available"><span aria-hidden="true">✓</span> <?= count($byStatus['available']) ?> confirmed</li>
                        <li class="legend-unavailable"><span aria-hidden="true">✗</span> <?= count($byStatus['unavailable']) ?> not available</li>
                        <li class="legend-unknown"><span aria-hidden="true">?</span> <?= count($byStatus['unknown']) ?> not yet verified</li>
                    </ul>
                </div>
            </div>

            <p class="place-note">
                The score reflects the accessibility features recorded for this venue. It is not a
                guarantee that the venue suits every person's needs.
            </p>
            <?php if ($hasDemo): ?>
                <p class="demo-note">Some details here are demonstration data for this prototype and have not been verified by the venue.</p>
            <?php endif; ?>

            <div class="feature-groups">
                <?php foreach ($featureGroups as $groupKey => $group): ?>
                    <?php if (!$group['items']) continue; ?>
                    <div class="feature-group">
                        <h3 id="group-<?= e($groupKey) ?>">
                            <span class="group-icon" aria-hidden="true"><?= e($group['icon']) ?></span>
                            <?= e($group['title']) ?>
                            <span class="group-count"><?= $group['confirmed'] ?> of <?= count($group['items']) ?> confirmed</span>
                        </h3>
                        <ul class="checklist" aria-labelledby="group-<?= e($groupKey) ?>">
                            <?php foreach ($group['items'] as $f): ?>
                                <?php
                                    $status = isset($statusInfo[$f['status']]) ? $f['status'] : 'unknown';
                                    [$symbol, $word] = $statusInfo[$status];
                                    $isNeed = in_array($f['feature_key'], $needs, true);
                                ?>
                                <li class="check check-<?= e($status) ?><?= $isNeed ? ' check-need' : '' ?>">
                                    <details>
                                        <summary class="check-row">
                                            <span class="check-symbol" aria-hidden="true"><?= $symbol ?></span>
                                            <span class="check-text">
                                                <span class="check-name">
                                                    <?= e($f['name']) ?>
                                                    <?php if ($isNeed): ?><span class="need-tag">Your need</span><?php endif; ?>
                                                </span>
                                                <?php if (!empty($f['notes'])): ?>
                                                    <span class="check-desc check-has-notes">Venue notes available</span>
                                                <?php endif; ?>
                                            </span>
                                            <span class="check-word">
                                                <?= e($word) ?>
                                                <?php if ($status !== 'unknown' && !empty($f['updated_at'])): ?>
                                                    <span class="check-date">Updated <?= e(date('M Y', strtotime($f['updated_at']))) ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <span class="check-chevron" aria-hidden="true">▾</span>
                                        </summary>
                                        <div class="check-more">
                                            <dl>
                                                <div>
                                                    <dt>At this venue</dt>
                                                    <dd><?= !empty($f['notes']) ? e($f['notes']) : 'No details have been recorded for this venue yet.' ?></dd>
                                                </div>
                                                <?php if (!empty($f['description'])): ?>
                                                    <div>
                                                        <dt>What this means</dt>
                                                        <dd><?= e($f['description']) ?></dd>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <dt>Last checked</dt>
                                                    <dd><?= $status !== 'unknown' && !empty($f['updated_at'])
                                                        ? e(date('j F Y', strtotime($f['updated_at'])))
                                                        : 'Not yet verified' ?></dd>
                                                </div>
                                            </dl>
                                            <?php if ($status !== 'available'): ?>
                                                <a class="request-link" href="send-request.php?venue_id=<?= (int) $venue['id'] ?>&amp;features=<?= urlencode($f['feature_key']) ?>">
                                                    Ask the venue about <?= e(strtolower($f['name'])) ?></a>
                                            <?php endif; ?>
                                        </div>
                                    </details>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Reviews -->
        <section class="place-section reviews" id="reviews" aria-labelledby="reviews-heading">
            <div class="reviews-head">
                <h2 id="reviews-heading">Reviews<?= $reviewCount ? ' <span class="reviews-total">(' . $reviewCount . ')</span>' : '' ?></h2>
                <a class="request-link" href="submit-review.php?venue_id=<?= (int) $venue['id'] ?>">
                    <?= $hasMyReview ? 'Edit your review' : 'Write a review' ?></a>
            </div>

            <?php if (!$reviews): ?>
                <p class="reviews-empty">
                    No reviews yet. Been to <?= e($venue['name']) ?>? Tell others how easy it was to get in and around.
                </p>
            <?php else: ?>
                <div class="reviews-summary">
                    <div class="summary-score">
                        <p class="summary-number"><?= e(number_format($reviewData['average'], 1)) ?></p>
                        <?= renderStars((float) $reviewData['average']) ?>
                        <p class="summary-caption">Overall experience</p>
                    </div>
                    <div class="summary-score">
                        <p class="summary-number"><?= e(number_format($reviewData['accessibility_average'], 1)) ?></p>
                        <?= renderStars((float) $reviewData['accessibility_average']) ?>
                        <p class="summary-caption">How accessible it felt</p>
                    </div>
                    <ul class="summary-spread" aria-label="How visitors rated their overall experience">
                        <?php foreach ($reviewData['distribution'] as $stars => $n): ?>
                            <li>
                                <span class="spread-label"><?= $stars ?> <span aria-hidden="true">★</span><span class="sr-only"> stars</span></span>
                                <span class="spread-bar" aria-hidden="true">
                                    <span style="width: <?= $reviewCount ? round($n / $reviewCount * 100) : 0 ?>%"></span>
                                </span>
                                <span class="spread-count"><?= $n ?><span class="sr-only"> <?= $n === 1 ? 'review' : 'reviews' ?></span></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php
                    $reviewGroups = [array_slice($reviews, 0, $reviewsShown), array_slice($reviews, $reviewsShown)];
                ?>
                <?php foreach ($reviewGroups as $gi => $group): ?>
                    <?php if (!$group) continue; ?>
                    <?php if ($gi === 1): ?>
                        <details class="reviews-more">
                            <summary>Show all <?= $reviewCount ?> reviews</summary>
                    <?php endif; ?>
                    <ul class="review-list">
                        <?php foreach ($group as $r): ?>
                            <?php $isMine = $myUserId && (int) $r['user_id'] === $myUserId; ?>
                            <li class="review-card<?= $isMine ? ' review-mine' : '' ?>">
                                <article aria-labelledby="review-<?= (int) $r['id'] ?>">
                                    <header class="review-top">
                                        <span class="review-avatar" aria-hidden="true"><?= e($initials($r['reviewer_name'])) ?></span>
                                        <span class="review-who">
                                            <strong><?= e($shortName($r['reviewer_name'])) ?></strong>
                                            <?php if ($isMine): ?><span class="need-tag">Your review</span><?php endif; ?>
                                            <span class="review-when">
                                                <?php if (!empty($r['visit_date'])): ?>
                                                    Visited <?= e(date('M Y', strtotime($r['visit_date']))) ?> &middot;
                                                <?php endif; ?>
                                                Posted <time datetime="<?= e(date('Y-m-d', strtotime($r['created_at']))) ?>"><?= e(date('j M Y', strtotime($r['created_at']))) ?></time>
                                            </span>
                                        </span>
                                    </header>

                                    <h3 id="review-<?= (int) $r['id'] ?>" class="review-title"><?= e($r['title']) ?></h3>

                                    <dl class="review-ratings">
                                        <div>
                                            <dt>Overall</dt>
                                            <dd><?= renderStars((float) $r['rating']) ?> <span class="rating-word"><?= e($ratingWords[(int) $r['rating']] ?? '') ?></span></dd>
                                        </div>
                                        <div class="rating-access">
                                            <dt>Accessibility</dt>
                                            <dd><?= renderStars((float) $r['accessibility_rating']) ?> <span class="rating-word"><?= e($ratingWords[(int) $r['accessibility_rating']] ?? '') ?></span></dd>
                                        </div>
                                    </dl>

                                    <p class="review-comment"><?= nl2br(e($r['comment'])) ?></p>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ($gi === 1): ?>
                        </details>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <p class="place-note">Reviews are personal experiences shared by visitors. They are checked by moderators but not verified by the venue.</p>
        </section>

        <!-- Know before you go -->
        <section class="place-section" aria-labelledby="know-heading">
            <h2 id="know-heading">Know before you go</h2>
            <ul class="know-list">
                <?php if ($byStatus['available']): ?>
                    <li><strong>Confirmed available:</strong>
                        <?= e(implode(', ', array_column($byStatus['available'], 'name'))) ?>.</li>
                <?php endif; ?>
                <?php if ($byStatus['unavailable']): ?>
                    <li><strong>Not available:</strong>
                        <?= e(implode(', ', array_column($byStatus['unavailable'], 'name'))) ?>.</li>
                <?php endif; ?>
                <?php if ($byStatus['unknown']): ?>
                    <li><strong>Not yet verified:</strong>
                        <?= e(implode(', ', array_column($byStatus['unknown'], 'name'))) ?>.
                        Please check with the venue before you visit.</li>
                <?php endif; ?>
            </ul>

            <p class="place-actions">
                <?php if ($notConfirmed): ?>
                    <a class="request-link"
                       href="send-request.php?venue_id=<?= (int) $venue['id'] ?>&amp;features=<?= urlencode(implode(',', $notConfirmed)) ?>">
                        Send a request to this venue</a>
                <?php endif; ?>
                <a class="request-link" href="#reviews">Read reviews<?= $reviewCount ? ' (' . $reviewCount . ')' : '' ?></a>
            </p>
        </section>

        <!-- Other places on the same campus -->
        <?php if ($campusPlaces): ?>
        <section class="place-section campus" aria-labelledby="campus-heading">
            <h2 id="campus-heading">
                <?= $venue['parent_id'] !== null ? 'More places at ' . e($campusName) : 'Places at ' . e($venue['name']) ?>
            </h2>
            <ul class="campus-list">
                <?php foreach ($campusPlaces as $cp): ?>
                    <?php
                        $cpScore = (int) $cp['accessibility_score'];
                        $cpBand  = $cpScore >= 70 ? 'high' : ($cpScore >= 50 ? 'mid' : 'low');
                    ?>
                    <li class="campus-card">
                        <span class="campus-score score-<?= $cpBand ?>" aria-hidden="true"><?= $cpScore ?></span>
                        <span class="campus-text">
                            <a href="venue-details.php?id=<?= (int) $cp['id'] ?><?= e($needsQuery) ?>"><?= e($cp['name']) ?></a>
                            <span class="campus-meta">
                                <?= e($cp['category_name'] ?? '') ?> &middot;
                                Score <?= $cpScore ?>/100, <?= e(getScoreLabel($cpScore)) ?>
                                <?php if ($cp['avg_rating'] !== null): ?> &middot; Rated <?= e($cp['avg_rating']) ?>/5<?php endif; ?>
                            </span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <!-- Something wrong? Report it -->
        <section class="report-box" id="report" aria-labelledby="report-heading">
            <details>
                <summary id="report-heading">Something wrong on this page? Report it</summary>
                <?php if (isLoggedIn()): ?>
                    <form method="post" action="venue-details.php?id=<?= (int) $venue['id'] ?>" class="report-form">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="report">
                        <fieldset>
                            <legend>What is wrong?</legend>
                            <?php foreach ($reportReasons as $key => $label): ?>
                                <label><input type="radio" name="reason" value="<?= e($key) ?>" required> <?= e($label) ?></label>
                            <?php endforeach; ?>
                        </fieldset>
                        <label for="report-details">Tell us more <span class="optional">(optional)</span></label>
                        <textarea id="report-details" name="details" rows="4" maxlength="1000"
                                  placeholder="For example: the ramp at the side entrance has been removed."></textarea>
                        <button type="submit" class="request-link">Send report</button>
                    </form>
                <?php else: ?>
                    <p><a href="login.php">Log in</a> to tell us what is wrong. Reports go to the AccessAble team, who check and fix the information.</p>
                <?php endif; ?>
            </details>
        </section>

    </div>
</main>

<?php if ($galleryForJs): ?>
<?php // Gallery photos handed to JavaScript as JSON for the previous/next arrows. ?>
<script>const galleryPhotos = <?= json_encode($galleryForJs, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="js/venue-gallery.js"></script>
<?php endif; ?>

<script>
// "Copy link" for the directions. The button only appears when the browser can copy.
(function () {
    var btn = document.getElementById('copy-directions');
    var status = document.getElementById('copy-status');
    if (!btn || !navigator.clipboard) { return; }
    btn.hidden = false;
    btn.addEventListener('click', function () {
        navigator.clipboard.writeText(btn.dataset.link).then(function () {
            status.textContent = 'Directions link copied. Paste it into any app.';
        }, function () {
            status.textContent = 'Could not copy. Use one of the other options instead.';
        });
    });
})();
</script>

<?php include 'includes/footer.php'; ?>