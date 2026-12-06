<?php
/**
 * AccessAble — Registration handler (SIGN-UP FEATURE, step 2 of 2)
 *
 * Receives POST from register.php, validates on the server, hashes the
 * password with password_hash() and logs the new user in.
 */
require_once __DIR__ . '/../includes/functions.php';

// Only accept POST requests with a valid CSRF token.
requirePostWithCsrf('register.php');

// Already logged in? No need to register again.
if (isLoggedIn()) {
    redirect(landingPage());
}

// ---- Read and clean the form fields -------------------------------------------
// preg_replace squeezes repeated spaces; strtolower makes emails case-insensitive.

$fullName  = trim(preg_replace('/\s+/', ' ', (string) ($_POST['full_name'] ?? '')));
$email     = strtolower(trim((string) ($_POST['email'] ?? '')));
$password  = (string) ($_POST['password'] ?? '');
$confirm   = (string) ($_POST['confirm_password'] ?? '');
$terms     = ($_POST['terms'] ?? '') === '1';
$redirect  = safeRedirectTarget($_POST['redirect'] ?? '', '');

// The ticked accessibility needs (checkboxes named needs[]). We keep only keys that
// really exist in the `features` table, so nobody can inject made-up values.
$needs = $_POST['needs'] ?? [];
$needs = is_array($needs) ? array_values(array_filter($needs, 'is_string')) : [];
$validKeys = array_column(getFeatures(), 'feature_key');
$needs = array_values(array_intersect($needs, $validKeys));

$backTo = 'register.php' . ($redirect !== '' ? '?redirect=' . urlencode($redirect) : '');

// ---- Validation --------------------------------------------------------------
// SERVER-SIDE VALIDATION: every rule is checked here even if the browser also checks,
// because browser checks can be bypassed. Each problem is stored in $errors[field].
$errors = [];

if ($fullName === '') {
    $errors['full_name'] = 'Please enter your name.';
} elseif (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
    $errors['full_name'] = 'Name must be between 2 and 100 characters.';
} elseif (!preg_match("/^[\p{L}\p{M}][\p{L}\p{M} .'\-]*$/u", $fullName)) {
    $errors['full_name'] = 'Name can only contain letters, spaces, hyphens, apostrophes and full stops.';
}

// Email must look valid and must not already be registered (database check).
if ($email === '') {
    $errors['email'] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    $errors['email'] = 'Please enter a valid email address.';
} elseif (getUserByEmail($email)) {
    $errors['email'] = 'An account with this email already exists. Try logging in instead.';
}

// Password rules: 8-72 characters, at least one letter and one number.
if ($password === '') {
    $errors['password'] = 'Please choose a password.';
} elseif (strlen($password) < 8) {
    $errors['password'] = 'Password must be at least 8 characters.';
} elseif (strlen($password) > 72) {
    $errors['password'] = 'Password must be 72 characters or fewer.';
} elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
    $errors['password'] = 'Password must include at least one letter and one number.';
}

if (!isset($errors['password']) && $password !== $confirm) {
    $errors['confirm_password'] = 'Passwords do not match.';
}

if (!$terms) {
    $errors['terms'] = 'Please confirm you will write honest reviews.';
}

// Any errors -> go back to the form, keeping what they typed.
if ($errors) {
    setOldInput(['full_name' => $fullName, 'email' => $email, 'terms' => $terms ? '1' : '', 'needs' => $needs]);
    setFormErrors($errors);
    redirect($backTo);
}

// ---- Create the account ---------------------------------------------------------
// DATABASE: insert the new user. The '?' placeholders make this a PREPARED STATEMENT
// (values are sent separately, which prevents SQL injection).
// password_hash() turns the password into a secure one-way hash before saving.
try {
    $stmt = getDB()->prepare(
        "INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'user')"
    );
    $stmt->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
    $userId = (int) getDB()->lastInsertId(); // the id MySQL gave the new user

    // Save their chosen accessibility needs in the user_preferences table.
    if ($needs) {
        saveUserPreferences($userId, $needs);
    }
} catch (PDOException $e) {
    // 23000 = duplicate email created between our check and the insert
    if ($e->getCode() === '23000') {
        setFormErrors(['email' => 'An account with this email already exists. Try logging in instead.']);
    } else {
        error_log('AccessAble registration failed: ' . $e->getMessage());
        setFormErrors(['general' => 'Something went wrong creating your account. Please try again.']);
    }
    setOldInput(['full_name' => $fullName, 'email' => $email, 'terms' => $terms ? '1' : '', 'needs' => $needs]);
    redirect($backTo);
}

// Success: log the new user straight in and show a welcome message.
clearOldInput();
loginUser(['id' => $userId, 'full_name' => $fullName, 'email' => $email, 'role' => 'user']);
setFlash('success', 'Welcome to AccessAble, ' . $fullName . '! Your account has been created.');
redirect($redirect !== '' ? $redirect : landingPage());
