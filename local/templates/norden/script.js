(function () {
  'use strict';
  var toggle = document.querySelector('.mobile-menu-toggle');
  var nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var opened = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', opened ? 'false' : 'true');
      nav.classList.toggle('is-open', !opened);
    });
  }
  document.querySelectorAll('img').forEach(function (image) {
    if (!image.hasAttribute('loading')) image.setAttribute('loading', 'lazy');
    image.addEventListener('error', function () { image.classList.add('image-failed'); });
  });
  document.querySelectorAll('.main-nav a').forEach(function (link) {
    if (link.pathname === window.location.pathname) link.classList.add('is-active');
  });
})();