/**
 * Categories page — scroll-reveal and keyboard-friendly card focus.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var cards = document.querySelectorAll('[data-category-card]');
    if (!cards.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      cards.forEach(function (card) {
        card.classList.add('is-visible');
      });
      return;
    }

    if (!('IntersectionObserver' in window)) {
      cards.forEach(function (card) {
        card.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries, obs) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        });
      },
      { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
    );

    cards.forEach(function (card) {
      observer.observe(card);
    });
  });
})();
