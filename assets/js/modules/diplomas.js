/**
 * Diplomas Lightbox Module — полностью динамический
 * Создаёт lightbox программно — никаких конфликтов с main.css
 */
(function () {
  "use strict";

  let currentIndex = 0;
  let links = [];
  let lightboxEl = null;
  let imageEl = null;
  let captionEl = null;

  // === Стили — inline, не конфликтуют с main.css ===
  const STYLES = `
    #diploma-lightbox-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.92);
      z-index: 999999;
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }
    #diploma-lightbox-overlay.active {
      display: flex !important;
    }
    #diploma-lightbox-container {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 95vw;
      max-height: 95vh;
    }
    #diploma-lightbox-image {
      max-width: 100%;
      max-height: 85vh;
      object-fit: contain;
      user-select: none;
      -webkit-user-drag: none;
    }
    #diploma-lightbox-close {
      position: fixed;
      top: 12px;
      right: 12px;
      width: 44px;
      height: 44px;
      border: none;
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      font-size: 28px;
      line-height: 1;
      border-radius: 50%;
      cursor: pointer;
      z-index: 1000000;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }
    #diploma-lightbox-close:hover {
      background: rgba(255, 255, 255, 0.3);
    }
    #diploma-lightbox-prev,
    #diploma-lightbox-next {
      position: fixed;
      top: 50%;
      transform: translateY(-50%);
      width: 48px;
      height: 48px;
      border: none;
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      font-size: 24px;
      border-radius: 50%;
      cursor: pointer;
      z-index: 1000000;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }
    #diploma-lightbox-prev:hover,
    #diploma-lightbox-next:hover {
      background: rgba(255, 255, 255, 0.3);
    }
    #diploma-lightbox-prev {
      left: 12px;
    }
    #diploma-lightbox-next {
      right: 12px;
    }
    #diploma-lightbox-caption {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      text-align: center;
      margin-top: 12px;
      max-width: 90vw;
      line-height: 1.4;
    }
    @media (max-width: 768px) {
      #diploma-lightbox-close {
        top: 8px;
        right: 8px;
        width: 40px;
        height: 40px;
        font-size: 24px;
      }
      #diploma-lightbox-prev {
        left: 8px;
      }
      #diploma-lightbox-next {
        right: 8px;
      }
      #diploma-lightbox-prev,
      #diploma-lightbox-next {
        width: 40px;
        height: 40px;
        font-size: 20px;
      }
    }
  `;

  // Вставляем стили
  const styleEl = document.createElement("style");
  styleEl.textContent = STYLES;
  document.head.appendChild(styleEl);

  // === Создаём lightbox элементы ===
  function createLightbox() {
    // Overlay
    const overlay = document.createElement("div");
    overlay.id = "diploma-lightbox-overlay";
    overlay.setAttribute("role", "dialog");
    overlay.setAttribute("aria-modal", "true");
    overlay.setAttribute("aria-label", "Просмотр изображения");

    // Container
    const container = document.createElement("div");
    container.id = "diploma-lightbox-container";

    // Image
    imageEl = document.createElement("img");
    imageEl.id = "diploma-lightbox-image";
    imageEl.alt = "";

    // Caption
    captionEl = document.createElement("p");
    captionEl.id = "diploma-lightbox-caption";

    // Close button
    const closeBtn = document.createElement("button");
    closeBtn.id = "diploma-lightbox-close";
    closeBtn.setAttribute("aria-label", "Закрыть");
    closeBtn.textContent = "×";
    closeBtn.addEventListener("click", closeLightbox);

    // Prev button
    const prevBtn = document.createElement("button");
    prevBtn.id = "diploma-lightbox-prev";
    prevBtn.setAttribute("aria-label", "Предыдущее");
    prevBtn.textContent = "‹";
    prevBtn.addEventListener("click", showPrev);

    // Next button
    const nextBtn = document.createElement("button");
    nextBtn.id = "diploma-lightbox-next";
    nextBtn.setAttribute("aria-label", "Следующее");
    nextBtn.textContent = "›";
    nextBtn.addEventListener("click", showNext);

    // Собираем
    container.appendChild(imageEl);
    container.appendChild(captionEl);
    overlay.appendChild(closeBtn);
    overlay.appendChild(prevBtn);
    overlay.appendChild(nextBtn);
    overlay.appendChild(container);
    document.body.appendChild(overlay);
    
    lightboxEl = overlay;
  }

  // === Открыть lightbox ===
  function openLightbox(index) {
    if (!lightboxEl) {
      lightboxEl = document.getElementById("diploma-lightbox-overlay");
    }
    currentIndex = index;
    updateLightbox();
    lightboxEl.classList.add("active");
    document.body.style.overflow = "hidden";
  }

  // === Закрыть lightbox ===
  function closeLightbox() {
    if (!lightboxEl) return;
    lightboxEl.classList.remove("active");
    document.body.style.overflow = "";
  }

  // === Обновить изображение ===
  function updateLightbox() {
    if (!imageEl || !captionEl) return;
    const link = links[currentIndex];
    const img = link.querySelector("img");
    imageEl.src = img.src;
    imageEl.alt = img.alt;
    captionEl.textContent = img.alt;
  }

  // === Навигация ===
  function showPrev() {
    currentIndex = (currentIndex - 1 + links.length) % links.length;
    updateLightbox();
  }

  function showNext() {
    currentIndex = (currentIndex + 1) % links.length;
    updateLightbox();
  }

  // === Инициализация ===
  function init() {
    links = Array.from(document.querySelectorAll("[data-lightbox]"));
    if (links.length === 0) return;

    createLightbox();

    // Клик по карточкам
    links.forEach(function (link, index) {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        openLightbox(index);
      });
    });

    // Клик по overlay закрывает
    lightboxEl.addEventListener("click", function (e) {
      if (e.target === lightboxEl) {
        closeLightbox();
      }
    });

    // Клавиатура
    document.addEventListener("keydown", function (e) {
      if (!lightboxEl || !lightboxEl.classList.contains("active")) return;
      switch (e.key) {
        case "Escape":
          closeLightbox();
          break;
        case "ArrowLeft":
          showPrev();
          break;
        case "ArrowRight":
          showNext();
          break;
      }
    });

    // Touch swipe
    let touchStartX = 0;
    let touchEndX = 0;

    lightboxEl.addEventListener(
      "touchstart",
      function (e) {
        touchStartX = e.changedTouches[0].screenX;
      },
      { passive: true }
    );

    lightboxEl.addEventListener(
      "touchend",
      function (e) {
        touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
          if (diff > 0) {
            showNext();
          } else {
            showPrev();
          }
        }
      },
      { passive: true }
    );
  }

  // Запускаем после DOM
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
