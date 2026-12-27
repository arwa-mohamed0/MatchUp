/* settings.js - Checks the three forms on the settings page. */

setUpForm('email-form', { email: checkEmail, email_password: checkNotEmpty });

setUpForm('password-form', {
  old_password: checkNotEmpty,
  password: checkPassword,
  password_confirm: checkSameAs('password')
});

setUpForm('delete-form', { delete_password: checkNotEmpty });

document.getElementById('delete-form').addEventListener('submit', function (event) {
  // defaultPrevented is true when the validation above already stopped the form
  if (!event.defaultPrevented && !window.confirm('Delete your account for good?')) {
    event.preventDefault();
  }
});
