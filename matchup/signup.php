<?php
/* signup.php - Create an account. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/form_parts.php';

require_guest();

$errors = [];
$form = ['full_name' => '', 'email' => '', 'birth_date' => '', 'looking_for' => ''];
$interestIds = isset($_GET['interest']) ? [(int) $_GET['interest']] : []; // chosen on the Explore page

if (form_was_sent()) {
    foreach (array_keys($form) as $field) {
        $form[$field] = post($field);
    }
    $password = post_password('password');
    $interestIds = post_interests();

    // array_filter keeps only the fields that have an error message
    $errors = array_filter([
        'full_name'        => check_name($form['full_name']),
        'email'            => check_email($form['email']),
        'password'         => check_password($password),
        'password_confirm' => $password === post_password('password_confirm') ? '' : 'The two passwords are different.',
        'birth_date'       => check_birth_date($form['birth_date']),
        'looking_for'      => check_goal($form['looking_for']),
        'interests'        => check_interests($interestIds),
    ]);

    if (!isset($errors['email']) && find_user_by_email($form['email'])) {
        $errors['email'] = 'This email already has an account. Log in instead.';
    }

    if (!$errors) {
        log_in(create_user($form + ['password' => $password], $interestIds));
        set_flash('Welcome to MatchUp, ' . $form['full_name'] . '!');
        redirect('dashboard.php');
    }
}

$pageTitle = 'Sign up';
$scripts = ['ajax.js', 'validation.js', 'signup.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Create an account</h1>
    <form action="signup.php" method="post" id="signup-form" class="form">
      <div>
        <?= csrf_field() ?>

        <div class="field">
          <label for="full_name">Full name</label>
          <input type="text" name="full_name" id="full_name" maxlength="60" value="<?= e($form['full_name']) ?>" />
          <?php print_error('full_name', $errors); ?>

        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="text" name="email" id="email" maxlength="120" value="<?= e($form['email']) ?>" />
          <?php print_error('email', $errors); ?>

          <span class="ok" id="email-ok"></span>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <span class="hint">8 or more characters, with a letter and a number.</span>
          <input type="password" name="password" id="password" maxlength="64" />
          <?php print_error('password', $errors); ?>

        </div>
        <div class="field">
          <label for="password_confirm">Repeat password</label>
          <input type="password" name="password_confirm" id="password_confirm" maxlength="64" />
          <?php print_error('password_confirm', $errors); ?>

        </div>
        <div class="field">
          <label for="birth_date">Date of birth</label>
          <span class="hint">You must be 18 or older. Other members see your age, not this date.</span>
          <input type="text" name="birth_date" id="birth_date" maxlength="10" value="<?= e($form['birth_date']) ?>" />
          <?php print_error('birth_date', $errors); ?>

        </div>
<?php print_goal_choices($form['looking_for'], $errors); ?>
<?php print_interest_choices($interestIds, $errors); ?>
        <p><button type="submit" class="button">Create account</button></p>
        <p>Already a member? <a href="login.php">Log in</a></p>
      </div>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
