/*
 * members.js - Member cards: the "Say hi" button, and building cards from JSON.
 * createMemberCard() makes the same card as includes/member_card.php.
 */

const HELLO_BUTTONS = {
  none: 'Say hi',
  received: 'Say hi back',
  sent: 'Take back hi',
  connected: 'Take back hi'
};

/* Makes an element with a class and text. textContent is safe: it never runs HTML. */
function createElement(tag, className, text) {
  const element = document.createElement(tag);
  if (className) {
    element.className = className;
  }
  if (text !== undefined) {
    element.textContent = text;
  }
  return element;
}

function sharedText(count) {
  if (count === 0) {
    return 'Nothing in common yet';
  }
  return count === 1 ? '1 shared interest' : count + ' shared interests';
}

/* Updates the button and the message beside it after the status changed. */
function showHelloStatus(button, status, email) {
  const message = button.parentNode.querySelector('.hello-message');
  button.className = 'hello ' + status;
  button.textContent = HELLO_BUTTONS[status];
  message.textContent = '';

  if (status === 'connected') {
    const link = createElement('a', '', email);
    link.href = 'mailto:' + email;
    message.append('You both said hi. Write to ', link);
  } else if (status === 'sent') {
    message.textContent = 'Hi sent. You will see their email if they say hi back.';
  }
}

function createMemberCard(member, myInitial) {
  const card = createElement('li', 'member');

  const overlap = createElement('div', 'overlap overlap-' + Math.min(member.shared.length, 4));
  overlap.append(createElement('span', 'circle me', myInitial), createElement('span', 'circle them', member.initial));

  const text = createElement('div', 'member-text');
  const facts = member.age + ' years old' + (member.city ? ', ' + member.city : '');
  text.append(
    createElement('h3', '', member.name),
    createElement('p', 'facts', facts + '. Looking for: ' + member.goalText.toLowerCase())
  );
  if (member.bio) {
    text.append(createElement('p', '', member.bio));
  }
  text.append(createElement('p', 'shared-count', sharedText(member.shared.length)));

  const tags = createElement('ul', 'tags');
  member.shared.forEach(function (name) {
    tags.append(createElement('li', 'shared', name));
  });
  member.other.forEach(function (name) {
    tags.append(createElement('li', '', name));
  });
  text.append(tags);

  const action = createElement('div', 'member-action');
  const button = createElement('button', 'hello');
  button.type = 'button';
  button.value = member.id;
  action.append(button, createElement('p', 'hello-message'));
  showHelloStatus(button, member.status, member.email);

  card.append(overlap, text, action);
  return card;
}

/* Sends the hello with AJAX and shows the new status. */
async function sayHello(button) {
  button.disabled = true;
  try {
    const answer = await postJson('api/hello.php', { memberId: Number(button.value) });
    showHelloStatus(button, answer.status, answer.email);
  } catch (error) {
    button.parentNode.querySelector('.hello-message').textContent = error.message;
  }
  button.disabled = false;
  button.focus();
}

// One listener for the whole page, so it also works for cards added later by AJAX.
document.getElementById('content').addEventListener('click', function (event) {
  const button = event.target.closest('button.hello');
  if (button) {
    sayHello(button);
  }
});
