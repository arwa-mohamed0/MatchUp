<?php
/* settings.php - Change email, change password, delete account. Each needs the current password. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/form_parts.php';

$me = require_login();
$errors = [];
$email = $me['email'];

/* Returns an error message when the typed current password is wrong. */
function check_current_password(string $field, array $me): string
{
    return password_verify(post_password($field), $me['password_hash']) ? '' : 'This is not your current password.';
}

if (form_was_sent()) {
    $action = post('action');

    if ($action === 'email') {
        $email = post('email');
        $errors = array_filter([
            'email'          => check_email($email),
            'email_password' => check_current_password('email_password', $me),
        ]);
        $owner = $errors ? null : find_user_by_email($email);
        if ($owner && $owner['id'] !== $me['id']) {
            $errors['email'] = 'This email already has an account.';
        }
        if (!$errors) {
            db()->prepare('UPDATE users SET email = ? WHERE id = ?')->execute([$email, $me['id']]);
            set_flash('Your email is changed.');
            redirect('settings.php');
        }
    }

    if ($action === 'password') {
        $new = post_password('password');
        $errors = array_filter([
            'old_password'     => check_current_password('old_password', $me),
            'password'         => check_password($new),
            'password_confirm' => $new === post_password('password_confirm') ? '' : 'The two passwords are different.',
        ]);
        if (!$errors) {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            set_flash('Your password is changed.');
            redirect('settings.php');
        }
    }

    if ($action === 'delete') {
        $errors = array_filter(['delete_password' => check_current_password('delete_password', $me)]);
        if (!$errors) {
            // interests and hellos are removed by ON DELETE CASCADE
            db()->prepare('DELETE FROM users WHERE id = ?')->execute([$me['id']]);
            log_out();
            set_flash('Your account is deleted.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Settings';
$scripts = ['validation.js', 'settings.js'];
require __DIR__ . '/includes/header.php';
?>
    <h1>Settings</h1>

    <form action="settings.php" method="post" id="email-form" class="form">
      <div>
        <h2>Change email</h2>
        <?= csrf_field() ?>

        <input type="hidden" name="action" value="email" />
        <div class="field">
          <label for="email">Email</label>
          <input type="text" name="email" id="email" maxlength="120" value="<?= e($email) ?>" />
          <?php print_error('email', $errors); ?>

        </div>
        <div class="field">
          <label for="email_password">Current password</label>
          <input type="password" name="email_password" id="email_password" maxlength="64" />
          <?php print_error('email_password', $errors); ?>

        </div>
        <p><button type="submit" class="button">Change email</button></p>
      </div>
    </form>

    <form action="settings.php" method="post" id="password-form" class="form">
      <div>
        <h2>Change password</h2>
        <?= csrf_field() ?>

        <input type="hidden" name="action" value="password" />
        <div class="field">
          <label for="old_password">Current password</label>
          <input type="password" name="old_password" id="old_password" maxlength="64" />
          <?php print_error('old_password', $errors); ?>

        </div>
        <div class="field">
          <label for="password">New password</label>
          <span class="hint">8 or more characters, with a letter and a number.</span>
          <input type="password" name="password" id="password" maxlength="64" />
          <?php print_error('password', $errors); ?>

        </div>
        <div class="field">
          <label for="password_confirm">Repeat new password</label>
          <input type="password" name="password_confirm" id="password_confirm" maxlength="64" />
          <?php print_error('password_confirm', $errors); ?>

        </div>
        <p><button type="submit" class="button">Change password</button></p>
      </div>
    </form>

    <form action="settings.php" method="post" id="delete-form" class="form">
      <div>
        <h2>Delete account</h2>
        <p>This removes your profile, interests and connections for good.</p>
        <?= csrf_field() ?>

        <input type="hidden" name="action" value="delete" />
        <div class="field">
          <label for="delete_password">Current password</label>
          <input type="password" name="delete_password" id="delete_password" maxlength="64" />
          <?php print_error('delete_password', $errors); ?>

        </div>
        <p><button type="submit" class="button danger">Delete account</button></p>
      </div>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
