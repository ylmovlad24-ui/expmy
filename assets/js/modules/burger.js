/**
 * Burger Menu Module
 * WCAG 2.4.3: Focus trap and focus restoration
 */
(function () {
  "use strict";

  let burger = null;
  let menuPanel = null;
  let menuOverlay = null;
  let isOpen = false;
  let keydownEscapeHandler = null;
  let keydownTrapHandler = null;
  let resizeHandler = null;

  function trapFocus(e) {
    if (!isOpen) {return;}

    const focusableElements = menuPanel.querySelectorAll(
      'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    );
    const firstFocusable = focusableElements[0];
    const lastFocusable = focusableElements[focusableElements.length - 1];

    if (e.key === "Tab") {
      if (e.shiftKey) {
        if (document.activeElement === firstFocusable) {
          e.preventDefault();
          lastFocusable.focus();
        }
      } else {
        if (document.activeElement === lastFocusable) {
          e.preventDefault();
          firstFocusable.focus();
        }
      }
    }
  }

  function announceToScreenReader(message) {
    const announcement = document.createElement("div");
    announcement.setAttribute("aria-live", "polite");
    announcement.setAttribute("aria-atomic", "true");
    announcement.className = "sr-only";
    announcement.textContent = message;
    document.body.appendChild(announcement);
    setTimeout(function () {
      document.body.removeChild(announcement);
    }, 1000);
  }

  function init() {
    burger = document.querySelector(".header__burger");
    menuPanel = document.querySelector(".header__menu-panel");
    menuOverlay = document.querySelector(".header__menu-overlay");

    if (!burger || !menuPanel || !menuOverlay) {
      return;
    }

    burger.setAttribute("aria-expanded", "false");
    menuPanel.setAttribute("aria-hidden", "true");

    burger.addEventListener("click", function (e) {
      e.preventDefault();
      toggleMenu();
    });

    menuOverlay.addEventListener("click", function () {
      closeMenu();
    });

    const directLinks = menuPanel.querySelectorAll(".header__menu-link");
    directLinks.forEach(function (link) {
      link.addEventListener("click", function () {
        closeMenu();
      });
    });

    const accordionLinks = menuPanel.querySelectorAll(".header__menu-accordion__item");
    accordionLinks.forEach(function (link) {
      link.addEventListener("click", function () {
        closeMenu();
      });
    });

    // Category links (close menu on click)
    const categoryLinks = menuPanel.querySelectorAll(".header__menu-category__list a");
    categoryLinks.forEach(function (link) {
      link.addEventListener("click", function () {
        closeMenu();
      });
    });

    // Category "Все" links (close menu on click)
    const categoryAllLinks = menuPanel.querySelectorAll(".header__menu-category__all");
    categoryAllLinks.forEach(function (link) {
      link.addEventListener("click", function () {
        closeMenu();
      });
    });

    // Accordion toggle
    const accordionToggles = menuPanel.querySelectorAll(".header__menu-accordion__toggle");
    accordionToggles.forEach(function (toggle) {
      toggle.addEventListener("click", function (e) {
        e.preventDefault();
        var accordion = toggle.closest(".header__menu-accordion");
        var content = accordion ? accordion.querySelector(".header__menu-accordion__content") : null;
        var expanded = toggle.getAttribute("aria-expanded") === "true";

        toggle.setAttribute("aria-expanded", String(!expanded));

        if (accordion) {
          accordion.classList.toggle("open", !expanded);
        }

        if (content) {
          content.style.display = expanded ? "none" : "block";
        }
      });
    });

    // Store handlers for cleanup
    keydownEscapeHandler = function (e) {
      if (e.key === "Escape" && isOpen) {
        e.preventDefault();
        closeMenu();
      }
    };
    document.addEventListener("keydown", keydownEscapeHandler);

    keydownTrapHandler = trapFocus;
    document.addEventListener("keydown", keydownTrapHandler);

    resizeHandler = function () {
      if (window.innerWidth > 1024 && isOpen) {
        closeMenu();
      }
    };
    window.addEventListener("resize", resizeHandler);
  }

  function openMenu() {
    isOpen = true;

    burger.classList.add("active");
    burger.setAttribute("aria-expanded", "true");
    burger.setAttribute("aria-label", "Закрыть меню");
    menuPanel.classList.add("active");
    menuOverlay.classList.add("active");
    menuPanel.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";

    const firstLink = menuPanel.querySelector("a, button, [tabindex]");
    if (firstLink) {
      setTimeout(function () {
        firstLink.focus();
      }, 100);
    }

    announceToScreenReader("Меню навигации открыто");
  }

  function closeMenu() {
    isOpen = false;

    burger.classList.remove("active");
    burger.setAttribute("aria-expanded", "false");
    burger.setAttribute("aria-label", "Открыть меню");
    menuPanel.classList.remove("active");
    menuOverlay.classList.remove("active");
    menuPanel.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";

    if (burger) {
      burger.focus();
    }

    const openDropdowns = menuPanel.querySelectorAll(".header__menu-dropdown.open");
    openDropdowns.forEach(function (dropdown) {
      dropdown.classList.remove("open");
      const toggle = dropdown.querySelector(".header__menu-dropdown-toggle");
      if (toggle) {toggle.setAttribute("aria-expanded", "false");}
    });

    announceToScreenReader("Меню навигации закрыто");
  }

  function toggleMenu() {
    if (isOpen) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  // Cleanup
  function cleanup() {
    if (keydownEscapeHandler) {
      document.removeEventListener("keydown", keydownEscapeHandler);
      keydownEscapeHandler = null;
    }
    if (keydownTrapHandler) {
      document.removeEventListener("keydown", keydownTrapHandler);
      keydownTrapHandler = null;
    }
    if (resizeHandler) {
      window.removeEventListener("resize", resizeHandler);
      resizeHandler = null;
    }
  }

  if (typeof window.BurgerMenu !== "undefined") {
    console.warn("BurgerMenu module already loaded");
  } else {
    window.BurgerMenu = {
      init: init,
      openMenu: openMenu,
      closeMenu: closeMenu,
      toggleMenu: toggleMenu,
      cleanup: cleanup,
      isOpen: function () {
        return isOpen;
      },
    };

    // Auto-initialize
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
    } else {
      init();
    }
  }
})();
