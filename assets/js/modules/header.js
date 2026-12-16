/**
 * Header Mega Menu Module
 * Handles desktop mega-menu hover/click and mobile accordion
 */
(function () {
  'use strict';

  // ===== DESKTOP MEGA MENU =====

  // Close all dropdowns
  function closeAllDropdowns() {
    var dropdowns = document.querySelectorAll('.header__nav-dropdown');
    dropdowns.forEach(function (dropdown) {
      dropdown.classList.remove('is-open');
      var toggle = dropdown.querySelector('.header__nav-link--dropdown');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    });
  }

  // Open dropdown
  function openDropdown(dropdown) {
    closeAllDropdowns();
    dropdown.classList.add('is-open');
    var toggle = dropdown.querySelector('.header__nav-link--dropdown');
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
  }

  // Close dropdowns when clicking outside
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.header__nav-dropdown')) {
      closeAllDropdowns();
    }
  });

  // Close on Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAllDropdowns();
    }
  });

  // ===== DROPDOWN HOVER / CLICK =====

  var dropdowns = document.querySelectorAll('.header__nav-dropdown');
  dropdowns.forEach(function (dropdown) {
    var toggle = dropdown.querySelector('.header__nav-link--dropdown');
    var isOpen = false;

    function handleEnter() {
      if (isOpen) {
        closeAllDropdowns();
      } else {
        openDropdown(dropdown);
      }
      isOpen = !isOpen;
    }

    if (toggle) {
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        handleEnter();
      });
    }
  });

  // ===== MEGA MENU CATEGORY SWITCH (hover) =====

  var sidebarItems = document.querySelectorAll('.header__mega-sidebar__item');
  sidebarItems.forEach(function (item) {
    item.addEventListener('mouseenter', function () {
      var category = this.getAttribute('data-category');

      // Переключаем активный sidebar item
      sidebarItems.forEach(function (i) {
        i.classList.remove('is-active');
      });
      this.classList.add('is-active');

      // Переключаем правые панели
      var panels = document.querySelectorAll('.header__mega-content__panel');
      panels.forEach(function (panel) {
        panel.classList.remove('is-active');
        if (panel.getAttribute('data-category') === category) {
          panel.classList.add('is-active');
        }
      });
    });
  });

  // ===== ACTIVE STATE =====

  var navLinks = document.querySelectorAll('.header__nav-link');
  function setActiveLink() {
    var currentPath = window.location.pathname;
    // Remove trailing slash
    currentPath = currentPath.replace(/\/$/, '');
    if (currentPath === '') currentPath = '/';

    navLinks.forEach(function (link) {
      var href = link.getAttribute('href');
      if (href && href !== '#' && href !== 'tel:+79059830969') {
        // Normalize href
        var normalizedHref = href.replace(/\/$/, '');
        if (normalizedHref === '') normalizedHref = '/';

        if (normalizedHref === currentPath || currentPath.indexOf(normalizedHref) === 0) {
          link.classList.add('header__nav-link--active');
        }
      }
    });
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setActiveLink);
  } else {
    setActiveLink();
  }

  // ===== HEADER SCROLL EFFECT =====

  var header = document.querySelector('.header');
  if (header) {
    var lastScroll = 0;

    window.addEventListener('scroll', function () {
      var currentScroll = window.pageYOffset;

      if (currentScroll > 10) {
        header.classList.add('header--scrolled');
      } else {
        header.classList.remove('header--scrolled');
      }

      lastScroll = currentScroll;
    }, { passive: true });
  }

  // ===== EXPORT =====
  if (typeof window.HeaderMenu === 'undefined') {
    window.HeaderMenu = {
      openDropdown: openDropdown,
      closeAllDropdowns: closeAllDropdowns,
    };
  }
})();
