<?php
/* matches.php - Connected members first, then potential matches ranked by shared interests. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/member_card.php';

$me = require_login();
$connected = array_filter(get_members($me), fn(array $member): bool => $member['status'] === 'connected');
$potential = array_filter(get_potential_matches($me), fn(array $member): bool => $member['status'] !== 'connected');

$pageTitle = 'Matches';
$scripts = ['ajax.js', 'members.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Your matches</h1>

    <div class="section">
      <h2>Connected</h2>
<?php if ($connected): ?>
      <ul class="members">
<?php foreach ($connected as $member) { print_member_card($member, $me); } ?>
      </ul>
<?php else: ?>
      <p>Nobody yet. You connect when you and another member have both said hi.</p>
<?php endif; ?>
    </div>

    <div class="section">
      <h2>Potential matches</h2>
<?php if ($potential): ?>
      <p class="reading">These members share your interests and are looking for the same thing. The closer the circles, the more you have in common.</p>
      <ul class="members">
<?php foreach ($potential as $member) { print_member_card($member, $me); } ?>
      </ul>
<?php else: ?>
      <p>No matches right now. <a href="profile.php">Add more interests</a> or <a href="discover.php">browse all members</a>.</p>
<?php endif; ?>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
