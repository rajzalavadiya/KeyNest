<?php
/**
 * Loaded by every endpoint in backend/api/.
 * Provides: config(), db(), input(), respond(), find_user(), verify_user_password().
 *
 * Responses stay plain text (or JSON for the vault list) because that is
 * what the Android app checks: an empty body means "failed".
 */

declare(strict_types=1);

$configFile = __DIR__ . '/../config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Server not configured: copy backend/config/config.example.php to config.php');
}
$GLOBALS['__config'] = require $configFile;

ini_set('display_errors', config('debug') ? '1' : '0');
error_reporting(E_ALL);
header('X-Content-Type-Options: nosniff');

/** Read a config value with dot notation, e.g. config('db.host'). */
function config(string $key, $default = null)
{
    $value = $GLOBALS['__config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            config('db.host'),
            (int) config('db.port', 3306),
            config('db.name')
        );
        $pdo = new PDO($dsn, config('db.user'), config('db.password'), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/** Trimmed POST value, or null when missing/empty. */
function input(string $name): ?string
{
    if (!isset($_POST[$name]) || !is_string($_POST[$name])) {
        return null;
    }
    $value = trim($_POST[$name]);
    return $value === '' ? null : $value;
}

/** Same as input(), but stops the request with an empty body when missing. */
function required(string $name): string
{
    $value = input($name);
    if ($value === null) {
        respond('');
    }
    return $value;
}

/** Send a response and stop. Arrays are sent as JSON. */
function respond($body, int $status = 200): void
{
    http_response_code($status);
    if (is_array($body)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($body, JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo $body;
    }
    exit;
}

function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        respond('', 405);
    }
}

function find_user(string $loginId): ?array
{
    $stmt = db()->prepare('SELECT id, name, login_id, password_hash FROM kn_users WHERE login_id = ?');
    $stmt->execute([$loginId]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/**
 * Check a password against the stored value.
 * Accounts copied from the old `user` table still hold plain text; those
 * are accepted once and upgraded to a hash.
 */
function verify_user_password(array $user, string $password): bool
{
    $stored = $user['password_hash'];
    // 'algo' is 0 (PHP < 7.4) or null (7.4+) when $stored is not a hash.
    $isHash = !empty(password_get_info($stored)['algo']);

    $ok = $isHash ? password_verify($password, $stored) : hash_equals($stored, $password);

    if ($ok && (!$isHash || password_needs_rehash($stored, PASSWORD_DEFAULT))) {
        set_user_password((int) $user['id'], $password);
    }
    return $ok;
}

function set_user_password(int $userId, string $password): void
{
    $stmt = db()->prepare('UPDATE kn_users SET password_hash = ? WHERE id = ?');
    $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
}

/**
 * Accepts Y-M-D with or without leading zeros (the app sends "2023-6-4").
 * Returns the date as YYYY-MM-DD, or null if it is not a real date.
 */
function valid_date(string $value): ?string
{
    if (!preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $value, $m)) {
        return null;
    }
    [, $y, $mo, $d] = $m;
    return checkdate((int) $mo, (int) $d, (int) $y)
        ? sprintf('%04d-%02d-%02d', $y, $mo, $d)
        : null;
}

set_exception_handler(function (Throwable $e) {
    error_log('[KeyNest] ' . $e->getMessage());
    respond(config('debug') ? $e->getMessage() : '', 500);
});
