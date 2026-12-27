<?php
/*
 * functions.php
 * Helpers used on every page: session, output escaping, login and form security.
 */
require_once __DIR__ . '/db.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

/* The choices for "What are you looking for?" (stored value => text shown). */
const GOALS = [
    'friends' => 'Friends',
    'dating'  => 'Dating',
    'both'    => 'Friends or dating',
];

/* Escapes text before it is printed in a page. This stops XSS attacks. */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/* Reads one text value from the submitted form. */
function post(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

/* Reads a password exactly as typed (spaces are not removed). */
function post_password(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

/* Reads the ticked interests as a list of whole numbers. */
function post_interests(): array
{
    $values = $_POST['interests'] ?? [];
    if (!is_array($values)) {
        return [];
    }
    $ids = array_map('intval', array_filter($values, 'is_string'));
    return array_values(array_unique($ids));
}

function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}

/* ---------- One-time messages, shown after a redirect ---------- */

function set_flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function take_flash(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}

/* ---------- Login ---------- */

function log_in(int $userId): void
{
    session_regenerate_id(true); // new session id, prevents session fixation
    $_SESSION['user_id'] = $userId;
}

function log_out(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

/* Returns the logged-in user's row, or null for a visitor. */
function current_user(): ?array
{
    static $user = false;

    if ($user === false) {
        $user = null;
        if (isset($_SESSION['user_id'])) {
            $query = db()->prepare('SELECT * FROM users WHERE id = ?');
            $query->execute([$_SESSION['user_id']]);
            $user = $query->fetch() ?: null;
        }
    }

    return $user;
}

/* Use at the top of pages that need an account. */
function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        set_flash('Log in to see that page.');
        redirect('login.php');
    }
    return $user;
}

/* Use at the top of pages meant for visitors only. */
function require_guest(): void
{
    if (current_user() !== null) {
        redirect('dashboard.php');
    }
}

/* ---------- CSRF protection: a secret token that must come back with each form ---------- */

function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '" />';
}

function csrf_is_valid(string $token): bool
{
    return hash_equals(csrf_token(), $token);
}

/* True when a form was submitted with a correct token. */
function form_was_sent(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!csrf_is_valid(post('csrf'))) {
        set_flash('The page was open too long. Please try again.');
        redirect(basename($_SERVER['SCRIPT_NAME']));
    }
    return true;
}

/* Age in full years from a YYYY-MM-DD date. */
function age_from(string $birthDate): int
{
    return (new DateTime($birthDate))->diff(new DateTime('today'))->y;
}
