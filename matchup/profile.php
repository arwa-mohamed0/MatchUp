<?php
/* profile.php - Edit name, city, bio, goal and interests. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/form_parts.php';

$me = require_login();
$errors = [];
$form = [
    'full_name'   => $me['full_name'],
    'city'        => (string) $me['city'],
    'bio'         => (string) $me['bio'],
    'looking_for' => $me['looking_for'],
];
$interestIds = get_user_interest_ids((int) $me['id']);

if (form_was_sent()) {
    foreach (array_keys($form) as $field) {
        $form[$field] = post($field);
    }
    $form['bio'] = str_replace("\r\n", "\n", $form['bio']); // count a new line as one character, like the browser
    $interestIds = post_interests();

    $errors = array_filter([
        'full_name'   => check_name($form['full_name']),
        'city'        => check_city($form['city']),
        'bio'         => check_bio($form['bio']),
        'looking_for' => check_goal($form['looking_for']),
        'interests'   => check_interests($interestIds),
    ]);

    if (!$errors) {
        $update = db()->prepare('UPDATE users SET full_name = ?, city = ?, bio = ?, looking_for = ? WHERE id = ?');
        $update->execute([$form['full_name'], $form['city'], $form['bio'], $form['looking_for'], $me['id']]);
        save_user_interests((int) $me['id'], $interestIds);
        set_flash('Your profile is saved.');
        redirect('profile.php');
    }
}

$pageTitle = 'My profile';
$scripts = ['validation.js', 'profile.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>My profile</h1>
    <form action="profile.php" method="post" id="profile-form" class="form">
      <div>
        <?= csrf_field() ?>

        <div class="field">
          <label for="full_name">Full name</label>
          <input type="text" name="full_name" id="full_name" maxlength="60" value="<?= e($form['full_name']) ?>" />
          <?php print_error('full_name', $errors); ?>

        </div>
        <div class="field">
          <label for="city">City (optional)</label>
          <input type="text" name="city" id="city" maxlength="50" value="<?= e($form['city']) ?>" />
          <?php print_error('city', $errors); ?>

        </div>
        <div class="field">
          <label for="bio">About you (optional)</label>
          <span class="hint" id="bio-count">Up to 300 characters.</span>
          <textarea name="bio" id="bio" rows="4" cols="40"><?= e($form['bio']) ?></textarea>
          <?php print_error('bio', $errors); ?>

        </div>
<?php print_goal_choices($form['looking_for'], $errors); ?>
<?php print_interest_choices($interestIds, $errors); ?>
        <p><button type="submit" class="button">Save profile</button></p>
      </div>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
