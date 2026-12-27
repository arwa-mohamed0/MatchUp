<?php
/* discover.php - All members. The filters use AJAX (js/discover.js) and JSON. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/member_card.php';

$me = require_login();
$chosenInterest = (int) ($_GET['interest'] ?? 0); // set when coming from the Explore page
$members = get_members($me, ['interest' => $chosenInterest]);

$pageTitle = 'Discover profiles';
$scripts = ['ajax.js', 'members.js', 'discover.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Discover profiles</h1>

    <form action="discover.php" method="get" id="filter-form">
      <div>
        <input type="hidden" id="my-initial" value="<?= e(mb_strtoupper(mb_substr($me['full_name'], 0, 1))) ?>" />
        <div class="field">
          <label for="search">Name or city</label>
          <input type="text" name="search" id="search" maxlength="60" />
        </div>
        <div class="field">
          <label for="interest">Interest</label>
          <select name="interest" id="interest">
            <option value="0">Any interest</option>
<?php foreach (get_interests() as $interest): ?>
            <option value="<?= $interest['id'] ?>"<?= (int) $interest['id'] === $chosenInterest ? ' selected="selected"' : '' ?>><?= e($interest['name']) ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="goal">Looking for</label>
          <select name="goal" id="goal">
            <option value="">Anything</option>
            <option value="friends">Friends</option>
            <option value="dating">Dating</option>
          </select>
        </div>
      </div>
    </form>

    <p id="result-count"><?= count($members) === 1 ? '1 member' : count($members) . ' members' ?></p>
    <div id="results">
<?php if ($members): ?>
      <ul class="members">
<?php foreach ($members as $member) { print_member_card($member, $me); } ?>
      </ul>
<?php else: ?>
      <p>Nobody fits these filters. Try another interest or clear the search.</p>
<?php endif; ?>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
