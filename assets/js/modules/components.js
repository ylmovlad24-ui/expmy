/**
 * Компоненты шапки и подвала
 * Загружает header.html и footer.html на все страницы
 */
(function () {
  "use strict";

  let globalClickHandler = null;

  function getBasePath() {
    const path = window.location.pathname;
    if (path === "/" || path === "/index.html") {return "";}
    const segments = path.split("/").filter(function (s) {
      return s.length > 0;
    });
    let result = "";
    for (let i = 0; i < segments.length; i++) {
      result += "../";
    }
    return result;
  }

  function loadComponent(filePath, containerId) {
    const basePath = getBasePath();
    const url = basePath + "components/" + filePath;

    fetch(url)
      .then(function (response) {
        if (!response.ok) {throw new Error("Failed to load " + filePath);}
        return response.text();
      })
      .then(function (html) {
        const container = document.getElementById(containerId);
        if (container) {
          container.innerHTML = html;
          adaptPathsForGitHubPages(container);
          if (filePath === "header.html") {
            initHeader();
            if (typeof window.BurgerMenu !== "undefined" && window.BurgerMenu.init) {
              window.BurgerMenu.init();
            }
          }
        }
      })
      .catch(function (error) {
        console.error("[components] Component load error:", error);
      });
  }

  function adaptPathsForGitHubPages(container) {
    const host = window.location.host;
    if (host.indexOf("github.io") === -1) {return;}

    const pathParts = window.location.pathname.split("/");
    const repoName = pathParts[1];
    if (!repoName) {return;}

    const prefix = "/" + repoName + "/";
    const allLinks = container.querySelectorAll("a[href]");
    allLinks.forEach(function (link) {
      const href = link.getAttribute("href");
      if (
        !href ||
        href.startsWith("tel:") ||
        href.startsWith("mailto:") ||
        href.startsWith("#") ||
        href.startsWith("http://") ||
        href.startsWith("https://") ||
        href.startsWith("javascript:")
      )
        {return;}

      if (href.startsWith("/") && !href.startsWith("//")) {
        const newHref = prefix + href.substring(1);
        link.setAttribute("href", newHref);
      }
    });
  }

  function initHeader() {
    const header = document.querySelector(".header");
    if (!header) {return;}

    // Desktop mega-menu dropdowns — hover + click
    const desktopToggles = header.querySelectorAll(".header__nav-link--dropdown");
    desktopToggles.forEach(function (toggle) {
      // Click to toggle
      toggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        const dropdown = this.closest(".header__nav-dropdown");
        if (!dropdown) {return;}
        const menu = dropdown.querySelector(".header__mega-menu, .header__simple-menu");
        const isExpanded = this.getAttribute("aria-expanded") === "true";

        header.querySelectorAll(".header__nav-dropdown").forEach(function (d) {
          if (d !== dropdown) {
            const btn = d.querySelector(".header__nav-link--dropdown");
            const m = d.querySelector(".header__mega-menu, .header__simple-menu");
            if (btn) {btn.setAttribute("aria-expanded", "false");}
            if (m) {m.classList.remove("is-open");}
          }
        });

        this.setAttribute("aria-expanded", String(!isExpanded));
        menu.classList.toggle("is-open", !isExpanded);
      });

      // Hover to open
      const dropdown = toggle.closest(".header__nav-dropdown");
      if (dropdown) {
        let closeTimeout = null;
        const menu = dropdown.querySelector(".header__mega-menu, .header__simple-menu");

        function openMenu() {
          header.querySelectorAll(".header__nav-dropdown").forEach(function (d) {
            const btn = d.querySelector(".header__nav-link--dropdown");
            const m = d.querySelector(".header__mega-menu, .header__simple-menu");
            if (btn) {btn.setAttribute("aria-expanded", "false");}
            if (m) {m.classList.remove("is-open");}
          });
          toggle.setAttribute("aria-expanded", "true");
          if (menu) {menu.classList.add("is-open");}
        }

        function closeMenu() {
          header.querySelectorAll(".header__nav-dropdown").forEach(function (d) {
            const btn = d.querySelector(".header__nav-link--dropdown");
            const m = d.querySelector(".header__mega-menu, .header__simple-menu");
            if (btn) {btn.setAttribute("aria-expanded", "false");}
            if (m) {m.classList.remove("is-open");}
          });
        }

        function cancelClose() {
          if (closeTimeout) {
            clearTimeout(closeTimeout);
            closeTimeout = null;
          }
        }

        // Hover on dropdown container (nav link)
        dropdown.addEventListener("mouseenter", function () {
          cancelClose();
          openMenu();
        });

        dropdown.addEventListener("mouseleave", function () {
          closeTimeout = setTimeout(closeMenu, 300);
        });

        // Hover on mega-menu itself — keep open when cursor is on menu
        if (menu) {
          menu.addEventListener("mouseenter", cancelClose);
          menu.addEventListener("mouseleave", function () {
            closeTimeout = setTimeout(closeMenu, 300);
          });
        }
      }

      toggle.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          this.click();
        }
        if (e.key === "Escape") {
          const dropdown = this.closest(".header__nav-dropdown");
          const menu = dropdown.querySelector(".header__mega-menu, .header__simple-menu");
          this.setAttribute("aria-expanded", "false");
          menu.classList.remove("is-open");
          this.blur();
        }
      });
    });

    // Mega menu sidebar — hover to switch panels
    const megaSidebar = header.querySelector(".header__mega-sidebar");
    if (megaSidebar) {
      const sidebarItems = megaSidebar.querySelectorAll(".header__mega-sidebar__item");
      const panels = header.querySelectorAll(".header__mega-content__panel");

      sidebarItems.forEach(function (item) {
        item.addEventListener("mouseenter", function () {
          const category = this.getAttribute("data-category");
          // Remove is-active from all items and panels
          sidebarItems.forEach(function (i) {
            i.classList.remove("is-active");
          });
          panels.forEach(function (p) {
            p.classList.remove("is-active");
          });
          // Add is-active to current
          this.classList.add("is-active");
          const panel = header.querySelector(
            ".header__mega-content__panel[data-category=" + category + "]"
          );
          if (panel) {panel.classList.add("is-active");}
        });
      });
    }

    // Close desktop dropdowns when clicking outside
    globalClickHandler = function (e) {
      if (!header.contains(e.target)) {
        header.querySelectorAll(".header__nav-dropdown").forEach(function (d) {
          const btn = d.querySelector(".header__nav-link--dropdown");
          const m = d.querySelector(".header__mega-menu, .header__simple-menu");
          if (btn) {btn.setAttribute("aria-expanded", "false");}
          if (m) {m.classList.remove("is-open");}
        });
      }
    };
    document.addEventListener("click", globalClickHandler);

    // Mobile accordion
    const accordions = header.querySelectorAll(".header__menu-accordion__toggle");
    accordions.forEach(function (toggle) {
      toggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        const accordion = this.closest(".header__menu-accordion");
        if (!accordion) {return;}
        const isOpen = accordion.classList.contains("open");

        this.setAttribute("aria-expanded", String(!isOpen));
        accordion.classList.toggle("open", !isOpen);
      });

      toggle.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          this.click();
        }
        if (e.key === "Escape") {
          const accordion = this.closest(".header__menu-accordion");
          this.setAttribute("aria-expanded", "false");
          accordion.classList.remove("open");
          this.blur();
        }
      });
    });
  }

  // Cleanup function
  let _destroyed = false;
  function cleanup() {
    if (_destroyed) {return;}
    _destroyed = true;
    if (globalClickHandler) {
      document.removeEventListener("click", globalClickHandler);
      globalClickHandler = null;
    }
  }

  // Sticky nav shadow for yuristam page
  function initYuristamNav() {
    const nav = document.querySelector(".yuristam-nav");
    if (!nav) {return;}

    function onScroll() {
      nav.classList.toggle("scrolled", window.scrollY > 64);
    }

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // Use DOMContentLoaded if still pending, otherwise execute immediately
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      loadComponent("header.html", "header-container");
      loadComponent("footer.html", "footer-container");
      initYuristamNav();
    });
  } else {
    loadComponent("header.html", "header-container");
    loadComponent("footer.html", "footer-container");
    initYuristamNav();
  }

  // Export for cleanup
  if (typeof window.ComponentsLoader !== "undefined") {
    console.warn("ComponentsLoader already loaded");
  } else {
    window.ComponentsLoader = {
      cleanup: cleanup,
    };
  }
})();
