/**
 * Unified dynamic path resolver for all subpages.
 * Works on localhost and GitHub Pages.
 * Dynamically calculates depth — works for ANY nesting level.
 */
(function () {
  "use strict";

  function getBasePathForAssets() {
    const path = window.location.pathname;

    // Root pages
    if (path === "/" || path === "/index.html") {return "";}

    // Count path segments after the leading slash
    const segments = path.split("/").filter((s) => s.length > 0);
    const depth = segments.length;

    let result = "";
    for (let i = 0; i < depth; i++) {
      result += "../";
    }
    return result;
  }

  function getBasePathForComponents() {
    return getBasePathForAssets();
  }

  // Export
  if (typeof window.PathUtils === "undefined") {
    window.PathUtils = {
      getBasePath: getBasePathForAssets,
      getComponentsBasePath: getBasePathForComponents,
    };
  }
})();
