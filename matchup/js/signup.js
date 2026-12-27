/* signup.js - Sign-up form: validation and the live "is this email free?" check (JSON). */

const emailInput = document.getElementById('email');
const emailOk = document.getElementById('email-ok');

async function checkEmailIsFree() {
  const email = emailInput.value.trim();
  emailOk.textContent = '';
  if (checkEmail(email) !== '') {
    return; // the format message is already shown
  }

  try {
    const answer = await getJson('api/check_email.php?email=' + encodeURIComponent(email));
    if (email !== emailInput.value.trim()) {
      return; // the user typed something else while we waited
    }
    if (answer.available) {
      emailOk.textContent = answer.message;
    } else {
      showError('email', answer.message);
    }
  } catch (error) {
    // Not serious: the server checks the email again when the form is sent.
  }
}

// XHTML 1.0 has no date input, so JavaScript turns the text box into a date picker.
document.getElementById('birth_date').type = 'date';
emailOk.setAttribute('role', 'status');

setUpForm('signup-form', {
  full_name: checkName,
  email: checkEmail,
  password: checkPassword,
  password_confirm: checkSameAs('password'),
  birth_date: checkBirthDate
}, [goalIsChosen, interestIsChosen]);

emailInput.addEventListener('change', checkEmailIsFree);
