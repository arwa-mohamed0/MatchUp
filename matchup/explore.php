<?php
/* explore.php - All interests. js/explore.js loads them as XML and shows the cards. */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Explore interests';
$scripts = ['ajax.js', 'explore.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Explore interests</h1>
    <p class="reading">Choose one to see how many members like it.</p>

    <div id="chosen-interest" class="notice hidden">
      <p id="chosen-text"></p>
      <p><a class="button" id="chosen-link" href="<?= $user ? 'discover.php' : 'signup.php' ?>"><?= $user ? 'See these members' : 'Sign up with this interest' ?></a></p>
    </div>

    <div id="interest-list"><p>Loading interests. This page needs JavaScript.</p></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
