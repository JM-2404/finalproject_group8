<?php
/**
 * AccessAble — Login handler (LOGIN FEATURE, step 2 of 2)
 *
 * Flow: login.php shows the form -> the form POSTs here -> we check the
 * email/password against the `users` table -> on success we store the user
 * in the SESSION and redirect; on failure we send them back with errors.
 *
 * Verifies credentials with password_verify(), starts a fresh session and
 * slows down repeated failed attempts.
 */
require_once __DIR__ . '/../includes/functions.php';

// Brute-force protection: after 5 wrong tries the user must wait 15 minutes.
const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_SECONDS    = 900; // 15 minutes

// Only accept a POST request that carries our hidden CSRF token (stops forged form posts).
requirePostWithCsrf('login.php');

// Read the form fields. trim() removes spaces; '?? \'\'' gives an empty string if a field is missing.

$email    = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');
$redirect = safeRedirectTarget($_POST['redirect'] ?? '', '');
$backTo   = 'login.php' . ($redirect !== '' ? '?redirect=' . urlencode($redirect) : '');

// ---- Throttle repeated failures ---------------------------------------------------
// The failed-attempt counter is kept in the session.
$attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'first' => time()];
if (time() - $attempts['first'] > LOCKOUT_SECONDS) {
    $attempts = ['count' => 0, 'first' => time()];
}
if ($attempts['count'] >= MAX_LOGIN_ATTEMPTS) {
    $wait = (int) ceil((LOCKOUT_SECONDS - (time() - $attempts['first'])) / 60);
    setOldInput(['email' => $email]);
    setFormErrors(['general' => "Too many failed attempts. Please wait {$wait} minute(s) and try again."]);
    redirect($backTo);
}

// ---- Validate input ----------------------------------------------------------------
$errors = [];
if ($email === '') {
    $errors['email'] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($password === '') {
    $errors['password'] = 'Please enter your password.';
}
// If anything is wrong, remember what they typed (old input), save the errors
// and go back to the form so the messages appear next to the fields.
if ($errors) {
    setOldInput(['email' => $email]);
    setFormErrors($errors);
    redirect($backTo);
}

// ---- Check credentials --------------------------------------------------------------
// DATABASE: look up the user row by email (prepared query in includes/functions.php).
$user = getUserByEmail($email);

// password_verify() compares the typed password with the HASH stored in the database.
// We never store plain passwords.
// Same message for unknown email and wrong password, so accounts can't be discovered.
if (!$user || !password_verify($password, $user['password_hash'])) {
    $attempts['count']++;
    $_SESSION['login_attempts'] = $attempts;
    setOldInput(['email' => $email]);
    setFormErrors(['general' => 'Incorrect email or password.']);
    redirect($backTo);
}

// Blocked/deactivated accounts can't log in.
if (!(int) $user['is_active']) {
    setOldInput(['email' => $email]);
    setFormErrors(['general' => 'This account has been deactivated. Please contact the AccessAble team.']);
    redirect($backTo);
}

// Upgrade the stored hash if PHP's default algorithm has changed.
if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    getDB()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
        ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
}

// SUCCESS: reset the counter and log the user in (loginUser() saves their id/name/role in $_SESSION).
unset($_SESSION['login_attempts']);
clearOldInput();
loginUser($user);

$firstName = explode(' ', $user['full_name'])[0];
setFlash('success', 'Welcome back, ' . $firstName . '!');

// Send them back to the page they wanted, or to their normal landing page.
if ($redirect !== '') {
    redirect($redirect);
}
redirect(landingPage($user['role'] === 'admin'));
