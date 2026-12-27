<?php
/* dashboard.php - First page after login: who said hi, best matches, links to the main pages. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/member_card.php';

$me = require_login();
$waiting = array_filter(get_members($me), fn(array $member): bool => $member['status'] === 'received');
$best = array_filter(get_potential_matches($me), fn(array $member): bool => $member['status'] === 'none');
$best = array_slice($best, 0, 3);

$pageTitle = 'Dashboard';
$scripts = ['ajax.js', 'members.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Hi, <?= e(explode(' ', $me['full_name'])[0]) ?></h1>

<?php if ($waiting): ?>
    <div class="section">
      <h2>Waiting for your answer</h2>
      <ul class="members">
<?php foreach ($waiting as $member) { print_member_card($member, $me); } ?>
      </ul>
    </div>
<?php endif; ?>

    <div class="section">
      <h2>Most in common with you</h2>
<?php if ($best): ?>
      <ul class="members">
<?php foreach ($best as $member) { print_member_card($member, $me); } ?>
      </ul>
      <p><a href="matches.php">See all your matches</a></p>
<?php else: ?>
      <p>No new matches right now. <a href="profile.php">Add more interests</a> to find more people.</p>
<?php endif; ?>
    </div>

    <div class="section">
      <h2>Go to</h2>
      <ul id="shortcuts">
        <li><a href="profile.php">My profile</a> <span>Edit your bio and interests</span></li>
        <li><a href="discover.php">Discover profiles</a> <span>Browse and filter every member</span></li>
        <li><a href="matches.php">Potential matches</a> <span>People who share your interests</span></li>
        <li><a href="settings.php">Settings</a> <span>Email, password and account</span></li>
      </ul>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
