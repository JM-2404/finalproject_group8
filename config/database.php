<?php
/**
 * AccessAble — Database connection (PDO)
 *
 * Credentials are NOT stored in this file. They are read, in order, from:
 *   1. config/env.php            (local file, ignored by Git — copy env.example.php)
 *   2. Server environment variables DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT
 *   3. XAMPP defaults (localhost / root / no password) for local development
 *
 * Viva note: every page that reads or writes data (venues, users, reviews)
 * loads this file first. It gives us ONE shared PDO connection to MySQL.
 *
 * Usage in any page:
 *   require_once __DIR__ . '/config/database.php';
 *   $pdo = getDB();          // or use the global $pdo created below
 */

// Guard so the file is only run once, even if several includes require it.
if (defined('ACCESSABLE_DB_LOADED')) {
    return;
}
define('ACCESSABLE_DB_LOADED', true);

// Load the private settings file (config/env.php) if it exists. It returns an array.
$envFile = __DIR__ . '/env.php';
$env = is_file($envFile) ? (require $envFile) : [];
if (!is_array($env)) {
    $env = [];
}

/** Read a setting from env.php, then the server environment, then a default. */
function accessableConfig(array $env, string $key, string $default): string
{
    if (isset($env[$key]) && $env[$key] !== '') {
        return (string) $env[$key];
    }
    $value = getenv($key);
    return ($value !== false && $value !== '') ? $value : $default;
}

// Turn each setting into a constant (DB_HOST, DB_NAME ...) usable anywhere.
define('DB_HOST', accessableConfig($env, 'DB_HOST', 'localhost'));
define('DB_PORT', accessableConfig($env, 'DB_PORT', '3306'));
define('DB_NAME', accessableConfig($env, 'DB_NAME', 'accessable'));
define('DB_USER', accessableConfig($env, 'DB_USER', 'root'));
define('DB_PASS', accessableConfig($env, 'DB_PASS', ''));
define('APP_ENV', accessableConfig($env, 'APP_ENV', 'development')); // 'production' on the live host

// Never show PHP errors to visitors on the live site.
if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

/**
 * Return the shared PDO connection (created once per request).
 * Uses real prepared statements, exceptions on error and associative fetches.
 */
function getDB(): PDO
{
    // 'static' keeps the connection between calls, so we only connect once per page load.
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // DSN = the address of the database: server, port, database name and character set.
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw an exception when a query fails
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows come back as ['column' => value] arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements (protects against SQL injection)
    ];

    // Try to connect. If MySQL is down or the details are wrong, show a friendly error.
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log('AccessAble DB connection failed: ' . $e->getMessage());
        http_response_code(503);
        if (APP_ENV === 'production') {
            exit('Sorry, AccessAble is temporarily unavailable. Please try again shortly.');
        }
        exit('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            . '<br>Check config/env.php and that MySQL is running and database/accessable.sql has been imported.');
    }

    return $pdo;
}

// Convenience global for teammates who prefer $pdo directly.
$pdo = getDB();
