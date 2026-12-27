<?php
/* POST api/hello.php  with JSON {"memberId": 5}   ->  JSON: the new status between the two members */
require_once __DIR__ . '/../includes/api.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Use POST.'], 405);
}

$me = require_login_json();

if (!csrf_is_valid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    send_json(['error' => 'The page was open too long. Reload it and try again.'], 403);
}

$input = json_decode(file_get_contents('php://input'), true);
$memberId = is_array($input) && is_int($input['memberId'] ?? null) ? $input['memberId'] : 0;

$query = db()->prepare('SELECT COUNT(*) FROM users WHERE id = ? AND id <> ?');
$query->execute([$memberId, $me['id']]);
if ((int) $query->fetchColumn() === 0) {
    send_json(['error' => 'This member is no longer on MatchUp.'], 404);
}

toggle_hello((int) $me['id'], $memberId);

foreach (get_members($me) as $member) {
    if ($member['id'] === $memberId) {
        send_json(['status' => $member['status'], 'email' => $member['email']]);
    }
}
