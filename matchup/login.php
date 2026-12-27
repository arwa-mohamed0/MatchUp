<?php
/* login.php - Log in with email and password. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/form_parts.php';

require_guest();

$errors = [];
$email = '';

if (form_was_sent()) {
    $email = post('email');
    $password = post_password('password');

    $errors = array_filter([
        'email'    => check_email($email),
        'password' => $password === '' ? 'Enter your password.' : '',
    ]);

    if (!$errors) {
        $account = find_user_by_email($email);
        if ($account && password_verify($password, $account['password_hash'])) {
            log_in((int) $account['id']);
            redirect('dashboard.php');
        }
        // the same message for both cases, so nobody can test which emails exist here
        $errors['password'] = 'The email or password is not correct.';
    }
}

$pageTitle = 'Log in';
$scripts = ['validation.js', 'login.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Log in</h1>
    <form action="login.php" method="post" id="login-form" class="form">
      <div>
        <?= csrf_field() ?>

        <div class="field">
          <label for="email">Email</label>
          <input type="text" name="email" id="email" maxlength="120" value="<?= e($email) ?>" />
          <?php print_error('email', $errors); ?>

        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" maxlength="64" />
          <?php print_error('password', $errors); ?>

        </div>
        <p><button type="submit" class="button">Log in</button></p>
        <p>New here? <a href="signup.php">Create an account</a></p>
      </div>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
