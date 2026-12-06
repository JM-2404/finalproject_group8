<?php
/**
 * AccessAble — Log out
 *
 * Clears the session and its cookie, then returns to the homepage.
 */
require_once __DIR__ . '/includes/functions.php';

// 1. Empty all session data (forgets user_id, role, etc.).
$_SESSION = [];

// 2. Expire the session cookie in the browser by setting a time in the past.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
}
// 3. Destroy the session on the server.
session_destroy();

// Start a clean session just to carry the goodbye message.
session_start();
session_regenerate_id(true);
setFlash('success', 'You have been logged out. See you soon!');

redirect('index.php');
