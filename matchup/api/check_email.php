<?php
/* GET api/check_email.php?email=...   ->  JSON: is this email free to use? */
require_once __DIR__ . '/../includes/api.php';

$email = is_string($_GET['email'] ?? null) ? trim($_GET['email']) : '';
$error = check_email($email);

if ($error !== '') {
    send_json(['available' => false, 'message' => $error], 422);
}

$available = find_user_by_email($email) === null;
send_json([
    'available' => $available,
    'message'   => $available ? 'This email is free to use.' : 'This email already has an account. Log in instead.',
]);
