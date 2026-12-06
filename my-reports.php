<?php
/**
 * MY REPORTS (account page, login required)
 * "Something wrong on this page?" reports the logged-in user sent, and what happened to them.
 */
// Sends visitors who are not logged in to login.php, then back here.
require_once __DIR__ . '/includes/auth-check.php';

// DATABASE: this user's reports joined with the venue name, newest first.
$stmt = getDB()->prepare(
    'SELECT rp.id, rp.reason, rp.details, rp.status, rp.created_at, rp.resolved_at,
            v.id AS venue_id, v.name AS venue_name
       FROM reports rp
       JOIN venues v ON v.id = rp.venue_id
      WHERE rp.user_id = :uid
   ORDER BY rp.created_at DESC'
);
$stmt->execute(['uid' => currentUserId()]);
$reports = $stmt->fetchAll();

// Turn the short codes stored in the database into readable sentences.
$reasonLabels = [
    'incorrect_feature'    => 'An accessibility feature is wrong',
    'wrong_details'        => 'The address, hours or other details are wrong',
    'closed'               => 'This place has closed',
    'inappropriate_review' => 'A review is inappropriate',
    'other'                => 'Something else',
];

// Symbol + words for each status (never colour alone).
$statusInfo = [
    'open'      => ['…', 'Waiting for the AccessAble team to check it'],
    'resolved'  => ['✓', 'Checked and fixed'],
    'dismissed' => ['–', 'Checked, no change was needed'],
];

$pageTitle  = 'My reports | AccessAble';
$pageStyles = ['css/explore.css', 'css/account.css'];

include 'includes/header.php';
include 'includes/navigation.php';
?>

<main id="main-content" class="explore account-page">

    <h1>My reports</h1>
    <p>Problems you reported on venue pages. The AccessAble team checks each report and updates the venue.</p>

    <?php displayFlash(); ?>

    <?php if (!$reports): ?>
        <div class="account-empty">
            <p>You have not reported anything yet. If something on a venue page is wrong, use
               <strong>Something wrong on this page? Report it</strong> at the bottom of that page.</p>
        </div>
    <?php endif; ?>

    <?php // One card per report: venue, date sent, reason, details and status. ?>
    <div class="request-list">
        <?php foreach ($reports as $r): ?>
            <?php [$symbol, $word] = $statusInfo[$r['status']] ?? ['?', $r['status']]; ?>
            <article class="request-card report-card report-<?= e($r['status']) ?>">
                <h2><a href="venue-details.php?id=<?= (int) $r['venue_id'] ?>"><?= e($r['venue_name']) ?></a></h2>
                <p class="request-meta">Sent <?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></p>
                <p><strong>What is wrong:</strong> <?= e($reasonLabels[$r['reason']] ?? $r['reason']) ?></p>
                <?php if (!empty($r['details'])): ?>
                    <p><strong>Your details:</strong> <?= nl2br(e($r['details'])) ?></p>
                <?php endif; ?>
                <p class="request-status">
                    <span aria-hidden="true"><?= $symbol ?></span> Status: <?= e($word) ?>
                    <?php if (!empty($r['resolved_at'])): ?>
                        (<?= e(date('j M Y', strtotime($r['resolved_at']))) ?>)
                    <?php endif; ?>
                </p>
            </article>
        <?php endforeach; ?>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
