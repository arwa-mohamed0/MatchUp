/* discover.js - Filters the members without reloading the page (AJAX with JSON). */

const filterForm = document.getElementById('filter-form');
const results = document.getElementById('results');
const resultCount = document.getElementById('result-count');
const myInitial = document.getElementById('my-initial').value;
let typingTimer = null;
let lastRequest = 0;

function showMembers(members) {
  resultCount.textContent = members.length === 1 ? '1 member' : members.length + ' members';
  results.textContent = '';

  if (members.length === 0) {
    results.append(createElement('p', '', 'Nobody fits these filters. Try another interest or clear the search.'));
    return;
  }
  const list = createElement('ul', 'members');
  members.forEach(function (member) {
    list.append(createMemberCard(member, myInitial));
  });
  results.append(list);
}

async function loadMembers() {
  lastRequest += 1;
  const thisRequest = lastRequest;
  const filters = new URLSearchParams(new FormData(filterForm));

  try {
    const answer = await getJson('api/members.php?' + filters.toString());
    // ignore an old answer that arrives after a newer one
    if (thisRequest === lastRequest) {
      showMembers(answer.members);
    }
  } catch (error) {
    resultCount.textContent = error.message;
  }
}

/* Waits until the user stops typing, so we do not send a request for every letter. */
function loadAfterTyping() {
  clearTimeout(typingTimer);
  typingTimer = setTimeout(loadMembers, 300);
}

resultCount.setAttribute('role', 'status');
document.getElementById('interest').addEventListener('change', loadMembers);
document.getElementById('goal').addEventListener('change', loadMembers);
document.getElementById('search').addEventListener('input', loadAfterTyping);
filterForm.addEventListener('submit', function (event) {
  event.preventDefault();
  loadMembers();
});
