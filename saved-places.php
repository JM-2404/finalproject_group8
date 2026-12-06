<?php
/**
 * SAVED PLACES (account page, login required) — the "favourites" feature
 * Venues the logged-in user saved with the "Save this place" button on a venue page.
 */
// Sends visitors who are not logged in to login.php, then back here.
require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/includes/explore-functions.php';   // venueImagePath()

// Remove a saved place (POST + CSRF).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePostWithCsrf('saved-places.php');
    $venueId = (int) ($_POST['venue_id'] ?? 0);
    if ($venueId > 0 && removeFavourite(currentUserId(), $venueId)) {
        setFlash('success', 'The place was removed from your saved places.');
    }
    redirect('saved-places.php');
}

// DATABASE: the venues this user saved (favourites table), see includes/functions.php.
$saved = getUserFavourites(currentUserId());

// The user's needs, so each card can say whether the place matches them.
$needs = getUserPreferences(currentUserId());
$statuses = [];
if ($saved && $needs) {
    // intval makes every id a number, so it is safe to put straight into the IN (...) list.
    $ids = implode(',', array_map('intval', array_column($saved, 'id')));
    $sql = "SELECT vf.venue_id, f.feature_key, vf.status
              FROM venue_features vf JOIN features f ON f.id = vf.feature_id
             WHERE vf.venue_id IN ($ids)";
    foreach (getDB()->query($sql) as $row) {
        $statuses[(int) $row['venue_id']][$row['feature_key']] = $row['status'];
    }
}

$pageTitle  = 'Saved places | AccessAble';
$pageStyles = ['css/explore.css', 'css/account.css'];

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="explore account-page">

    <h1>Saved places</h1>
    <p>Places you saved with the <strong>Save this place</strong> button on a venue page.</p>

    <?php displayFlash(); ?>

    <?php if (!$saved): ?>
        <div class="account-empty">
            <p>You have not saved any places yet.</p>
            <p><a class="request-link" href="explore.php">Explore venues</a></p>
        </div>
    <?php else: ?>
        <ul class="saved-grid">
            <?php foreach ($saved as $v): ?>
                <?php
                    $score = (int) $v['accessibility_score'];
                    // Colour band for the score badge: high (70+), mid (50-69), low (under 50).
                    $band  = $score >= 70 ? 'high' : ($score >= 50 ? 'mid' : 'low');
                    $image = venueImagePath($v['slug'], $v['image'] ?? null);

                    // Same three rules as the Explore filters.
                    $outcome = '';
                    if ($needs) {
                        $missing = $unknown = 0;
                        foreach ($needs as $key) {
                            $st = $statuses[(int) $v['id']][$key] ?? 'unknown';
                            if ($st === 'unavailable') {
                                $missing++;
                            } elseif ($st !== 'available') {
                                $unknown++;
                            }
                        }
                        $outcome = $missing ? 'not-met' : ($unknown ? 'unverified' : 'met');
                    }
                    $outcomeText = [
                        'met'        => '✓ Meets your needs',
                        'unverified' => '? Some of your needs are not yet verified',
                        'not-met'    => '✗ Does not meet all your needs',
                    ];
                ?>
                <li class="saved-card">
                    <?php if ($image !== ''): ?>
                        <img src="<?= e($image) ?>" alt="" loading="lazy">
                    <?php endif; ?>
                    <div class="saved-body">
                        <h2><a href="venue-details.php?id=<?= (int) $v['id'] ?>"><?= e($v['name']) ?></a></h2>
                        <p class="request-meta"><?= e($v['category_name'] ?? '') ?> &middot; <?= e($v['city']) ?></p>
                        <p class="saved-score">
                            <span class="mini-score score-<?= $band ?>" aria-hidden="true"><?= $score ?></span>
                            <span>Accessibility score <?= $score ?>/100 (<?= e(getScoreLabel($score)) ?>)
                                <?php if ($v['avg_rating'] !== null): ?><br>Rated <?= e($v['avg_rating']) ?>/5<?php endif; ?>
                            </span>
                        </p>
                        <?php if ($outcome !== ''): ?>
                            <p class="match-badge match-<?= $outcome ?>"><?= $outcomeText[$outcome] ?></p>
                        <?php endif; ?>
                        <p class="request-meta">Saved <?= e(date('j M Y', strtotime($v['saved_at']))) ?></p>
                        <?php // Remove button: posts back to this same page (handled at the top). ?>
                        <form method="post" action="saved-places.php">
                            <?= csrfField() ?>
                            <input type="hidden" name="venue_id" value="<?= (int) $v['id'] ?>">
                            <button type="submit" class="link-button">Remove<span class="sr-only"> <?= e($v['name']) ?> from saved places</span></button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
