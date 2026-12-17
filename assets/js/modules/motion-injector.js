/**
 * Motion Design 2026 — Auto-injector (Optimized v3)
 * 1. Загружает GSAP ОДИН раз через gsap-loader.js
 * 2. Остальные motion модули ждут GSAP и инициализируются
 * 3. Лёгкие скрипты — defer, тяжёлые — после load
 */
(function () {
  "use strict";

  // Guard: prevent double execution
  if (window.__MOTION_INJECTOR_LOADED__) return;
  window.__MOTION_INJECTOR_LOADED__ = true;

  const basePath = "/";
  const path = window.location.pathname;
  const isSubpage =
    path.indexOf("/sudebnaya/") !== -1 ||
    path.indexOf("/vnesudebnaya/") !== -1 ||
    path.indexOf("/recenziya/") !== -1 ||
    path.indexOf("/avtotehnicheskaya/") !== -1 ||
    path.indexOf("/avtotovarovedcheskaya/") !== -1 ||
    path.indexOf("/uzly-i-agregaty/") !== -1 ||
    path.indexOf("/tovarovedcheskaya-b2b/") !== -1 ||
    path.indexOf("/services/review/") !== -1;

  // === 1. GSAP LOADER (синхронный — выполняется ДО defer-скриптов) ===
  const gsapLoader = document.createElement("script");
  gsapLoader.src = "/assets/js/modules/gsap-loader.js";
  document.head.appendChild(gsapLoader);

  // === 2. ЛЁГКИЕ СКРИПТЫ (defer — не блокируют рендеринг) ===
  const lightScripts = [
    "/assets/js/modules/form-micro-interactions.js",
    "/assets/js/modules/animated-icons.js",
    "/assets/js/modules/clip-reveals.js",
    "/assets/js/modules/page-transitions.js",
    "/assets/js/modules/scroll-velocity.js",
    "/assets/js/modules/marquee.js",
    "/assets/js/modules/card-glare.js",
    "/assets/js/modules/section-spotlight.js",
    "/assets/js/modules/section-transitions.js",
  ];

  lightScripts.forEach(function (src) {
    const script = document.createElement("script");
    script.src = src;
    script.defer = true;
    document.head.appendChild(script);
  });

  // === 3. GSAP АНИМАЦИИ (defer — ждут загрузки GSAP) ===
  if (isSubpage) {
    const gsapScripts = [
      "/assets/js/modules/motion.js?v=3",
      "/assets/js/modules/uni-steps-motion.js",
      "/assets/js/modules/webgl-gradient.js",
      "/assets/js/modules/parallax.js",
    ];

    // Для страницы рецензий
    if (
      path.indexOf("/recenziya/") !== -1 ||
      path.indexOf("/services/review/") !== -1
    ) {
      gsapScripts.push("/assets/js/modules/review-motion.js");
    }

    gsapScripts.forEach(function (src) {
      const script = document.createElement("script");
      script.src = src;
      script.defer = true;
      document.head.appendChild(script);
    });
  }

  // === 4. ТЯЖЁЛЫЕ СКРИПТЫ (после load — только на десктопе) ===
  window.addEventListener("load", function () {
    if (!("ontouchstart" in window)) {
      const heavyScripts = [
        "/assets/js/modules/lenis-scroll.js",
        "/assets/js/modules/custom-cursor.js",
        "/assets/js/modules/3d-cards.js",
      ];

      heavyScripts.forEach(function (src) {
        const script = document.createElement("script");
        script.src = src;
        script.async = true;
        document.head.appendChild(script);
      });
    }
  });

  console.log("Motion: Optimized v3 loaded");
})();
