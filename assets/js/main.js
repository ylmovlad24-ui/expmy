/**
 * АвтоЭксперт — Main entry point (объединённый avtoyurist + dianomi)
 * Loads all modules in order
 */
(function () {
  "use strict";

  function init() {
    // Favicon — создаём SVG favicon динамически, чтобы убрать 404
    if (!document.querySelector('link[rel="icon"]')) {
      const faviconSVG =
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="14" fill="#e8731a"/><text x="16" y="22" font-size="16" font-weight="bold" text-anchor="middle" fill="#fff" font-family="Arial,sans-serif">\u042D</text></svg>';
      const blob = new Blob([faviconSVG], { type: "image/svg+xml" });
      const url = URL.createObjectURL(blob);
      const link = document.createElement("link");
      link.rel = "icon";
      link.type = "image/svg+xml";
      link.href = url;
      document.head.appendChild(link);
    }

    // 1. FAQ Accordion
    if (typeof FaqAccordion !== "undefined" && FaqAccordion.init) {FaqAccordion.init();}

    // 2. Tab switching
    if (typeof TabSwitcher !== "undefined" && TabSwitcher.init) {TabSwitcher.init();}

    // 3. Calculators
    if (typeof Calculator !== "undefined") {
      if (Calculator.initFull) {Calculator.initFull();}
      if (Calculator.initCompact) {Calculator.initCompact();}
    }

    // 4. Smooth scroll & header shadow
    if (typeof SmoothScroll !== "undefined" && SmoothScroll.init) {SmoothScroll.init();}

    // 5. Scroll progress bar
    const scrollProgress = document.querySelector(".scroll-progress");
    if (scrollProgress) {
      window.addEventListener(
        "scroll",
        function () {
          const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
          const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
          const scrollPercent = (scrollTop / docHeight) * 100;
          scrollProgress.style.setProperty("--scroll-width", scrollPercent + "%");
        },
        { passive: true }
      );
    }

    // 6. Back to top button
    const backToTop = document.querySelector(".back-to-top");
    if (backToTop) {
      window.addEventListener(
        "scroll",
        function () {
          if (window.pageYOffset > 300) {
            backToTop.classList.add("visible");
          } else {
            backToTop.classList.remove("visible");
          }
        },
        { passive: true }
      );
      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    }
  }

  // Use DOMContentLoaded if still pending, otherwise execute immediately
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
