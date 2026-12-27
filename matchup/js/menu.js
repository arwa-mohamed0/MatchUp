/* menu.js - Opens and closes the navigation menu on small screens. */

function toggleMenu() {
  const menu = document.getElementById('menu');
  const isOpen = menu.classList.toggle('open');
  document.getElementById('menu-button').setAttribute('aria-expanded', String(isOpen));
}

// The class "js" lets the CSS hide the menu only when JavaScript can open it again.
document.body.classList.add('js');
document.getElementById('menu-button').setAttribute('aria-expanded', 'false');
document.getElementById('menu-button').addEventListener('click', toggleMenu);
