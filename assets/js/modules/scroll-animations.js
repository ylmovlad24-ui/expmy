/**
 * Scroll Animations — Block reveals with GSAP ScrollTrigger
 * Side-effect module: initializes on import
 */
(function () {
  "use strict";

  function initGSAPBlockReveals() {
    if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {return;}

    const scrollTriggers = [];

    document.querySelectorAll(".block-reveal").forEach(function (block) {
      const tl = gsap.timeline({
        scrollTrigger: {
          trigger: block,
          start: "top 80%",
          end: "top 20%",
          scrub: true,
        },
      });

      const elements = block.querySelectorAll(".block-reveal__element");
      elements.forEach(function (el) {
        tl.from(el, { opacity: 0, y: 50 }, 0);
      });

      scrollTriggers.push(tl.scrollTrigger);
    });
  }

  // Initialize when GSAP is ready
  if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
    initGSAPBlockReveals();
  } else if (typeof GSAPLoader !== "undefined" && GSAPLoader.ready) {
    GSAPLoader.ready().then(initGSAPBlockReveals);
  }
})();
