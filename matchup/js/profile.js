/* profile.js - Checks the profile form and counts the characters of the bio. */

function showBioCount() {
  const used = Array.from(document.getElementById('bio').value.trim()).length;
  document.getElementById('bio-count').textContent = used + ' of ' + MAXIMUM_BIO + ' characters used.';
}

setUpForm('profile-form', {
  full_name: checkName,
  city: checkCity,
  bio: checkBio
}, [goalIsChosen, interestIsChosen]);

document.getElementById('bio').addEventListener('input', showBioCount);
showBioCount();
