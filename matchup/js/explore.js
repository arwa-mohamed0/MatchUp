/* explore.js - Loads the interests as XML and shows them as cards, grouped by category. */

/* Reads the text of one child element, for example <name>Football</name>. */
function readText(element, tagName) {
  return element.getElementsByTagName(tagName)[0].textContent;
}

/* Turns the XML document into a simple list of objects. */
function parseInterests(xml) {
  return Array.from(xml.getElementsByTagName('interest')).map(function (element) {
    return {
      id: element.getAttribute('id'),
      name: readText(element, 'name'),
      category: readText(element, 'category'),
      members: Number(readText(element, 'members'))
    };
  });
}

/* Shows the message for the chosen interest. */
function chooseInterest(interest, card) {
  const people = interest.members === 1 ? '1 member likes it.' : interest.members + ' members like it.';
  const link = document.getElementById('chosen-link');

  document.querySelectorAll('.interest-card').forEach(function (other) {
    other.classList.toggle('chosen', other === card);
    other.setAttribute('aria-pressed', String(other === card));
  });
  document.getElementById('chosen-text').textContent = 'You chose ' + interest.name + '. ' + people;
  link.href = link.getAttribute('href').split('?')[0] + '?interest=' + interest.id;
  document.getElementById('chosen-interest').classList.remove('hidden');
}

function createInterestCard(interest) {
  const item = document.createElement('li');
  const card = document.createElement('button');
  card.type = 'button';
  card.className = 'interest-card';
  card.textContent = interest.name;
  card.setAttribute('aria-pressed', 'false');
  card.addEventListener('click', function () {
    chooseInterest(interest, card);
  });
  item.appendChild(card);
  return item;
}

function showInterests(xml) {
  const container = document.getElementById('interest-list');
  const lists = {}; // one <ul> for each category
  container.textContent = '';

  parseInterests(xml).forEach(function (interest) {
    if (!lists[interest.category]) {
      const heading = document.createElement('h2');
      heading.textContent = interest.category;
      lists[interest.category] = document.createElement('ul');
      lists[interest.category].className = 'interest-cards';
      container.append(heading, lists[interest.category]);
    }
    lists[interest.category].appendChild(createInterestCard(interest));
  });
}

function showLoadError() {
  document.getElementById('interest-list').textContent = 'The interests did not load. Refresh the page to try again.';
}

document.getElementById('chosen-text').setAttribute('role', 'status');
getXml('api/interests.php', showInterests, showLoadError);
