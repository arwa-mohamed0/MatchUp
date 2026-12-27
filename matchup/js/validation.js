/*
 * validation.js - Checks forms in the browser before they are sent.
 * The same rules are in includes/validation.php, because the server must check too.
 * Every check returns an error message, or '' when the value is fine.
 */

const PATTERNS = {
  name: /^\p{L}[\p{L} '\-]{2,59}$/u,
  email: /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9\-]+(\.[A-Za-z0-9\-]+)*\.[A-Za-z]{2,}$/,
  password: /^(?=.*[A-Za-z])(?=.*[0-9]).{8,64}$/,
  date: /^([0-9]{4})-([0-9]{2})-([0-9]{2})$/,
  city: /^\p{L}[\p{L} '\-]{1,49}$/u
};
const MINIMUM_AGE = 18;
const MAXIMUM_BIO = 300;

function checkName(value) {
  return PATTERNS.name.test(value.trim()) ? '' : 'Enter your full name using letters only (3 to 60).';
}

function checkEmail(value) {
  return PATTERNS.email.test(value.trim()) ? '' : 'Enter an email like name@example.com.';
}

function checkPassword(value) {
  return PATTERNS.password.test(value) ? '' : 'Use 8 to 64 characters with at least one letter and one number.';
}

function checkNotEmpty(value) {
  return value === '' ? 'Enter your password.' : '';
}

function checkCity(value) {
  const city = value.trim();
  return city === '' || PATTERNS.city.test(city) ? '' : 'Use letters only for the city (2 to 50).';
}

function checkBio(value) {
  // Array.from counts an emoji as one character, like the server does
  return Array.from(value.trim()).length <= MAXIMUM_BIO ? '' : 'Keep this under ' + MAXIMUM_BIO + ' characters.';
}

function checkBirthDate(value) {
  const parts = PATTERNS.date.exec(value.trim());
  if (!parts) {
    return 'Enter your full date of birth, like 2006-04-25.';
  }
  const year = Number(parts[1]);
  const month = Number(parts[2]);
  const day = Number(parts[3]);
  const date = new Date(year, month - 1, day);
  // JavaScript turns 31 February into March, so compare the parts again
  if (date.getMonth() !== month - 1 || date.getDate() !== day) {
    return 'Enter your full date of birth, like 2006-04-25.';
  }
  if (date > new Date() || year < 1920) {
    return 'Check the year of your date of birth.';
  }
  const birthday = new Date(year + MINIMUM_AGE, month - 1, day);
  return birthday > new Date() ? 'You must be ' + MINIMUM_AGE + ' or older to join MatchUp.' : '';
}

/* Makes a check that compares a field with another field. */
function checkSameAs(otherId) {
  return function (value) {
    return value === document.getElementById(otherId).value ? '' : 'The two passwords are different.';
  };
}

/* Shows (or clears) the message under a field. */
function showError(fieldId, message) {
  const input = document.getElementById(fieldId);
  document.getElementById(fieldId + '-error').textContent = message;
  if (input) {
    input.classList.toggle('invalid', message !== '');
    input.setAttribute('aria-invalid', String(message !== ''));
  }
}

/* Checks one text field, shows the message, and returns true when it is fine. */
function validateField(fieldId, check) {
  const message = check(document.getElementById(fieldId).value);
  showError(fieldId, message);
  return message === '';
}

/* Checks that at least one radio button or checkbox with this name is ticked. */
function validateChoice(form, inputName, errorName, message) {
  const isChosen = form.querySelector('input[name="' + inputName + '"]:checked') !== null;
  showError(errorName, isChosen ? '' : message);
  return isChosen;
}

/*
 * Connects a form to its checks.
 * fields:      { fieldId: checkFunction }
 * extraChecks: list of functions that return true or false (optional)
 */
function setUpForm(formId, fields, extraChecks = []) {
  const form = document.getElementById(formId);
  const fieldIds = Object.keys(fields);

  fieldIds.forEach(function (fieldId) {
    const input = document.getElementById(fieldId);
    input.setAttribute('aria-describedby', fieldId + '-error');
    // Clear an old message while the user types, so the page does not move when they click the button
    input.addEventListener('input', function () {
      showError(fieldId, '');
    });
    // "change" fires when the user leaves a field after editing it
    input.addEventListener('change', function () {
      validateField(fieldId, fields[fieldId]);
    });
  });

  form.addEventListener('submit', function (event) {
    // map (not every) so that all the messages appear at once
    const results = fieldIds.map(function (fieldId) {
      return validateField(fieldId, fields[fieldId]);
    }).concat(extraChecks.map(function (check) {
      return check(form);
    }));

    if (results.includes(false)) {
      event.preventDefault();
      const firstInvalid = form.querySelector('.invalid') || form.querySelector('fieldset input');
      firstInvalid.focus();
    }
  });
}

/* The two choice checks shared by the sign-up and profile forms. */
function goalIsChosen(form) {
  return validateChoice(form, 'looking_for', 'looking_for', 'Choose what you are looking for.');
}

function interestIsChosen(form) {
  return validateChoice(form, 'interests[]', 'interests', 'Choose at least one interest.');
}
