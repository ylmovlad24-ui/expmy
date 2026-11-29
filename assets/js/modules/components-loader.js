/**
 * Подгрузка общих компонентов (header, footer) через fetch.
 * Работает на всех .html-страницах без серверной части.
 * При переходе на Битрикс этот код можно будет заменить на PHP-include.
 */
(function () {
  "use strict";

  /**
   * Определяет относительный путь к components/ от текущей страницы.
   */
  function getComponentsPath() {
    const scripts = document.querySelectorAll('script[src*="components-loader"]');
    if (scripts.length === 0) {return "../components/";} // fallback

    const src = scripts[0].getAttribute("src");
    const parts = src.split("/");
    parts.pop(); // убираем filename.js

    // Если скрипт лежит в js/, убираем ещё 'js'
    if (parts[parts.length - 1] === "js") {
      parts.pop();
    }

    return parts.join("/") + "/components/";
  }

  const base = getComponentsPath();

  /**
   * Загружает HTML-фрагмент и вставляет в контейнер.
   */
  function loadComponent(containerId, componentFile) {
    const container = document.getElementById(containerId);
    if (!container) {
      console.warn("[components-loader] Контейнер #" + containerId + " не найден");
      return;
    }

    fetch(base + componentFile)
      .then(function (response) {
        if (!response.ok) {throw new Error("HTTP " + response.status + " для " + componentFile);}
        return response.text();
      })
      .then(function (html) {
        container.innerHTML = html;
      })
      .catch(function (err) {
        console.error("[components-loader] Критическая ошибка при загрузке " + componentFile + ":", err);
        container.innerHTML = "<!-- Не удалось загрузить " + componentFile + " -->";
      });
  }

  // Загружаем header и footer
  loadComponent("header-root", "header.html");
  loadComponent("footer-root", "footer.html");
})();
