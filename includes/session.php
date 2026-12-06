<?php
/**
 * AccessAble — Session start + login checks (no database needed)
 *
 * Loaded automatically by includes/functions.php. navigation.php also loads it,
 * so pages that don't use the database (e.g. index.php) still know who is logged in.
 */

// A SESSION is how PHP remembers a visitor between pages (e.g. who is logged in).
// Start one only if it has not already been started.
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    // Make the session cookie safer: only sent over HTTPS when available,
    // not readable by JavaScript (httponly), and not sent from other sites (samesite).
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!function_exists('isLoggedIn')) {
    /** Session verification guard for protected routes. */
    // True when someone is logged in. login-process.php stores user_id in the session.
    function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    /** True when the logged-in user has the 'admin' role. */
    function isAdmin(): bool
    {
        return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
    }

    /** The logged-in user's id number, or null for visitors. */
    function currentUserId(): ?int
    {
        return isLoggedIn() ? (int) $_SESSION['user_id'] : null;
    }
}
