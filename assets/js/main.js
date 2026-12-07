/**
 * Assam Explorer main JavaScript.
 *
 * Handles mobile menu drawer toggle, dropdown accessibility,
 * and FAQ accordion interactions.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initMobileMenu();
    initDropdownAccessibility();
    initFaqAccordion();
  });

  /**
   * Mobile menu drawer toggle.
   */
  function initMobileMenu() {
    var toggleBtn = document.querySelector('.ae-mobile-toggle');
    var drawer = document.querySelector('.ae-nav-wrap') || document.querySelector('.ae-mobile-drawer');
    var closeBtn = document.querySelector('.ae-mobile-close');

    if (!toggleBtn || !drawer) {
      return;
    }

    function openDrawer() {
      drawer.classList.add('is-open');
      toggleBtn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('ae-menu-open');
    }

    function closeDrawer() {
      drawer.classList.remove('is-open');
      toggleBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('ae-menu-open');
    }

    toggleBtn.addEventListener('click', function () {
      if (drawer.classList.contains('is-open')) {
        closeDrawer();
      } else {
        openDrawer();
      }
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', closeDrawer);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
        toggleBtn.focus();
      }
    });
  }

  /**
   * Dropdown menu keyboard & aria-expanded accessibility.
   */
  function initDropdownAccessibility() {
    var dropdownParents = document.querySelectorAll('.ae-nav .menu-item-has-children');

    dropdownParents.forEach(function (item) {
      var link = item.querySelector('a');
      if (!link) {
        return;
      }

      link.setAttribute('aria-expanded', 'false');

      item.addEventListener('mouseenter', function () {
        link.setAttribute('aria-expanded', 'true');
      });

      item.addEventListener('mouseleave', function () {
        link.setAttribute('aria-expanded', 'false');
      });

      link.addEventListener('focus', function () {
        link.setAttribute('aria-expanded', 'true');
      });

      item.addEventListener('focusout', function (e) {
        if (!item.contains(e.relatedTarget)) {
          link.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  /**
   * FAQ accordion: clicking .ae-faq-question toggles .active and .ae-faq-answer.
   */
  function initFaqAccordion() {
    var questions = document.querySelectorAll('.ae-faq-question');

    if (!questions.length) {
      return;
    }

    questions.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.ae-faq-item');
        var answer = item ? item.querySelector('.ae-faq-answer') : btn.nextElementSibling;
        var isActive = btn.classList.contains('active');

        questions.forEach(function (otherBtn) {
          var otherItem = otherBtn.closest('.ae-faq-item');
          var otherAnswer = otherItem ? otherItem.querySelector('.ae-faq-answer') : otherBtn.nextElementSibling;
          otherBtn.classList.remove('active');
          otherBtn.setAttribute('aria-expanded', 'false');
          if (otherItem) {
            otherItem.classList.remove('active');
          }
          if (otherAnswer) {
            otherAnswer.classList.remove('active');
          }
        });

        if (!isActive) {
          btn.classList.add('active');
          btn.setAttribute('aria-expanded', 'true');
          if (item) {
            item.classList.add('active');
          }
          if (answer) {
            answer.classList.add('active');
          }
        }
      });
    });
  }
})();
