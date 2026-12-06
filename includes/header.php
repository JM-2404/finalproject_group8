
<?php
/**
 * AccessAble — Shared page header (top of every page)
 *
 * Prints the <head> section: page title, fonts and stylesheets.
 * Before including it, a page can set:
 *   $pageTitle  - text shown in the browser tab
 *   $pageStyles - extra CSS files just for that page (e.g. ['css/home.css'])
 */
// '??' means: use the page's value if it was set, otherwise this default.
$pageTitle = $pageTitle ?? 'AccessAble | Every Space Welcomes Everyone';
$pageStyles = $pageStyles ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Discover accessible venues and make informed decisions before visiting.">

    <?php // htmlspecialchars() escapes the text so it can't inject HTML (XSS protection). ?>
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <?php // Global styles used on every page, then any page-specific styles below. ?>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/drawer.css">

    <?php foreach ($pageStyles as $stylesheet): ?>
        <link rel="stylesheet"
              href="<?php echo htmlspecialchars($stylesheet); ?>">
    <?php endforeach; ?>

</head>
<body>
<?php // Accessibility: keyboard / screen-reader users can jump straight to the main content. ?>
<a href="#main-content" class="skip-link">Skip to content</a>
