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
    initDestinationFilters();
    initSpotsCarousel();
    initGalleryLightbox();
    initItineraryAccordion();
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

    function resetMobileSubmenus() {
      var openItems = drawer.querySelectorAll('.menu-item-has-children.is-open');
      openItems.forEach(function (item) {
        item.classList.remove('is-open');
        var link = item.querySelector(':scope > a');
        if (link) {
          link.setAttribute('aria-expanded', 'false');
        }
      });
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
      resetMobileSubmenus();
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

    document.addEventListener('click', function (e) {
      if (!drawer.classList.contains('is-open')) {
        return;
      }
      if (!drawer.contains(e.target) && !toggleBtn.contains(e.target)) {
        closeDrawer();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
        toggleBtn.focus();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 1024 && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });
  }

  /**
   * Dropdown menu keyboard, aria-expanded, and mobile accordion toggle.
   */
  function initDropdownAccessibility() {
    var dropdownParents = document.querySelectorAll('.ae-nav-menu .menu-item-has-children');

    if (!dropdownParents.length) {
      return;
    }

    dropdownParents.forEach(function (item) {
      var link = item.querySelector(':scope > a');
      if (!link) {
        return;
      }

      link.setAttribute('aria-expanded', 'false');

      item.addEventListener('mouseenter', function () {
        if (window.innerWidth > 1024) {
          link.setAttribute('aria-expanded', 'true');
        }
      });

      item.addEventListener('mouseleave', function () {
        if (window.innerWidth > 1024) {
          link.setAttribute('aria-expanded', 'false');
        }
      });

      link.addEventListener('focus', function () {
        if (window.innerWidth > 1024) {
          link.setAttribute('aria-expanded', 'true');
        }
      });

      item.addEventListener('focusout', function (e) {
        if (window.innerWidth > 1024 && !item.contains(e.relatedTarget)) {
          link.setAttribute('aria-expanded', 'false');
        }
      });

      link.addEventListener('click', function (e) {
        if (window.innerWidth > 1024) {
          return;
        }

        var isOpen = item.classList.contains('is-open');
        var href = (link.getAttribute('href') || '').trim();

        if (!isOpen || href === '#' || href === '') {
          e.preventDefault();
        }

        if (item.parentElement) {
          var siblings = item.parentElement.querySelectorAll(':scope > .menu-item-has-children.is-open');
          siblings.forEach(function (sibling) {
            if (sibling !== item) {
              sibling.classList.remove('is-open');
              var siblingLink = sibling.querySelector(':scope > a');
              if (siblingLink) {
                siblingLink.setAttribute('aria-expanded', 'false');
              }
            }
          });
        }

        item.classList.toggle('is-open', !isOpen);
        link.setAttribute('aria-expanded', String(!isOpen));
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

  /**
   * Destination catalog category filters.
   */
  function initDestinationFilters() {
    var buttons = document.querySelectorAll('.ae-dest-filter-btn');
    var cards = document.querySelectorAll('.ae-dest-card');

    if (!buttons.length || !cards.length) {
      return;
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter') || 'all';

        buttons.forEach(function (otherBtn) {
          otherBtn.classList.remove('active');
          otherBtn.setAttribute('aria-pressed', 'false');
        });

        btn.classList.add('active');
        btn.setAttribute('aria-pressed', 'true');

        cards.forEach(function (card) {
          var category = card.getAttribute('data-category');
          if (filter === 'all' || category === filter) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  }

  /**
   * Top Attractions 2-card horizontal carousel with left/right arrows.
   */
  function initSpotsCarousel() {
    var track = document.querySelector('.ae-sdest-spots-grid');
    var arrows = document.querySelectorAll('.ae-spots-arrow');

    if (!track || !arrows.length) {
      return;
    }

    arrows.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var card = track.querySelector('.ae-sdest-spot-card');
        var step = card ? card.offsetWidth + 18 : 340;
        var dir = btn.getAttribute('data-dir') === 'prev' ? -1 : 1;
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
      });
    });
  }

  /**
   * Destination Gallery Lightbox modal.
   */
  function initGalleryLightbox() {
    var items = document.querySelectorAll('.ae-gallery-item');
    var modal = document.getElementById('ae-lightbox');
    if (!items.length || !modal) {
      return;
    }

    var imgEl = modal.querySelector('.ae-lightbox__img');
    var capEl = modal.querySelector('.ae-lightbox__caption');
    var closeBtn = modal.querySelector('.ae-lightbox__close');
    var prevBtn = modal.querySelector('.ae-lightbox__prev');
    var nextBtn = modal.querySelector('.ae-lightbox__next');
    var currentIdx = 0;

    function showSlide(idx) {
      currentIdx = (idx + items.length) % items.length;
      var item = items[currentIdx];
      imgEl.src = item.getAttribute('data-src') || '';
      imgEl.alt = item.getAttribute('data-caption') || '';
      capEl.textContent = item.getAttribute('data-caption') || '';
    }

    function openLightbox(idx) {
      showSlide(idx);
      modal.hidden = false;
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      modal.classList.remove('is-open');
      modal.hidden = true;
      document.body.style.overflow = '';
    }

    items.forEach(function (item, idx) {
      item.addEventListener('click', function () {
        openLightbox(idx);
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', closeLightbox);
    }
    if (prevBtn) {
      prevBtn.addEventListener('click', function () { showSlide(currentIdx - 1); });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () { showSlide(currentIdx + 1); });
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeLightbox();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (!modal.classList.contains('is-open')) {
        return;
      }
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft') {
        showSlide(currentIdx - 1);
      } else if (e.key === 'ArrowRight') {
        showSlide(currentIdx + 1);
      }
    });
  }

  /**
   * Curated Itinerary Day-by-Day accordion (one open at a time).
   */
  function initItineraryAccordion() {
    var toggles = document.querySelectorAll('.ae-itinerary-toggle');
    if (!toggles.length) {
      return;
    }

    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var step = btn.closest('.ae-itinerary-step');
        var panel = step ? step.querySelector('.ae-itinerary-panel') : btn.nextElementSibling;
        var isActive = btn.classList.contains('active');

        toggles.forEach(function (otherBtn) {
          var otherStep = otherBtn.closest('.ae-itinerary-step');
          var otherPanel = otherStep ? otherStep.querySelector('.ae-itinerary-panel') : otherBtn.nextElementSibling;
          otherBtn.classList.remove('active');
          otherBtn.setAttribute('aria-expanded', 'false');
          if (otherStep) otherStep.classList.remove('active');
          if (otherPanel) otherPanel.classList.remove('active');
        });

        if (!isActive) {
          btn.classList.add('active');
          btn.setAttribute('aria-expanded', 'true');
          if (step) step.classList.add('active');
          if (panel) panel.classList.add('active');
        }
      });
    });
  }
})();
