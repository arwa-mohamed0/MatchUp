<?php
/*
 * api.php
 * Shared helpers for the JSON files in the api folder.
 */
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/queries.php';
require_once __DIR__ . '/validation.php';

/* Sends an array to the browser as JSON and stops. */
function send_json(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* Like require_login(), but answers with JSON instead of a redirect. */
function require_login_json(): array
{
    $user = current_user();
    if ($user === null) {
        send_json(['error' => 'Your session has ended. Log in again.'], 401);
    }
    return $user;
}
