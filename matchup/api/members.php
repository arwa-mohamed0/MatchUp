<?php
/* GET api/members.php?interest=3&goal=friends&search=sara   ->  JSON list of members */
require_once __DIR__ . '/../includes/api.php';

$me = require_login_json();

$goal = $_GET['goal'] ?? '';
$search = $_GET['search'] ?? '';

$members = get_members($me, [
    'interest' => (int) ($_GET['interest'] ?? 0),
    'goal'     => in_array($goal, ['friends', 'dating'], true) ? $goal : '',
    'search'   => is_string($search) ? mb_substr(trim($search), 0, 60) : '',
]);

send_json(['count' => count($members), 'members' => $members]);
