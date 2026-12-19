(function () {
  'use strict';

  // Bitrix Composite: bypass stale cached HTML during internal navigation.
  // The documented ncc=1 parameter forces a fresh page response.
  document.addEventListener('click', function (event) {
    var anchor = event.target && event.target.closest ? event.target.closest('a[href]') : null;
    if (!anchor || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (anchor.target && anchor.target !== '_self') return;
    try {
      var target = new URL(anchor.href, window.location.href);
      if (target.origin !== window.location.origin || target.hash && target.pathname === window.location.pathname) return;
      if (!target.searchParams.has('ncc')) {
        target.searchParams.set('ncc', '1');
        anchor.href = target.pathname + target.search + target.hash;
      }
    } catch (e) {}
  }, true);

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
    image.loading = 'eager';
    image.decoding = 'async';
    image.addEventListener('error', function () {
      image.classList.add('image-failed');
      image.setAttribute('data-image-error', '1');
    });
  });
  document.querySelectorAll('.main-nav a').forEach(function (link) {
    if (link.pathname === window.location.pathname) link.classList.add('is-active');
  });
})();