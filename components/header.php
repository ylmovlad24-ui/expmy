<header class="header">
  <div class="container header__inner">
    <!-- Logo -->
    <a href="/" class="header__logo">
      <span class="header__logo-text">Независимая экспертиза</span>
    </a>

    <!-- Desktop Navigation -->
    <nav class="header__nav" aria-label="Основная навигация">

      <!-- Экспертизы — Mega Menu -->
      <div class="header__nav-dropdown" data-dropdown="expertizy">
        <button class="header__nav-link header__nav-link--dropdown" aria-expanded="false" aria-controls="mega-expertizy">
          Экспертизы
          <svg class="header__nav-arrow" viewBox="0 0 12 8" fill="none">
            <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <div class="header__mega-menu" id="mega-expertizy" role="menu">
          <div class="header__mega-grid">
            <!-- Левая колонка: категории -->
            <div class="header__mega-sidebar">
              <div class="header__mega-sidebar__item is-active" data-category="avto-tech">Автотехническая</div>
              <div class="header__mega-sidebar__item" data-category="avto-trade">Автотовароведческая</div>
              <div class="header__mega-sidebar__item" data-category="tovar">Товароведческая</div>
            </div>

            <!-- Правая колонка: подпункты -->
            <div class="header__mega-content">
              <!-- Автотехническая -->
              <div class="header__mega-content__panel is-active" data-category="avto-tech">
                <a href="/avtotehnicheskaya/" class="header__mega-content__title-link">Автотехническая экспертиза</a>
                <p class="header__mega-content__desc">Обстоятельства ДТП, скорость, тормозной путь, техническое состояние ТС</p>
                <ul class="header__mega-content__list">
                  <li><a href="/avtotehnicheskaya/obstoyatelstva-dtp/">Обстоятельства ДТП</a></li>
                  <li><a href="/avtotehnicheskaya/tekhnicheskoe-sostoyanie/">Техническое состояние ТС</a></li>
                  <li><a href="/avtotehnicheskaya/sledy/">Следы на ТС и месте ДТП</a></li>
                  <li><a href="/avtotehnicheskaya/video-zvuk/">Криминалистическая экспертиза видео- и звукозаписей</a></li>
                </ul>
              </div>

              <!-- Автотовароведческая -->
              <div class="header__mega-content__panel" data-category="avto-trade">
                <a href="/avtotovarovedcheskaya/" class="header__mega-content__title-link">Автотовароведческая экспертиза</a>
                <p class="header__mega-content__desc">Рыночная стоимость, ущерб, УТС, износ, идентификация ТС</p>
                <ul class="header__mega-content__list">
                  <li><a href="/avtotovarovedcheskaya/osago/">В рамках ОСАГО</a></li>
                  <li><a href="/avtotovarovedcheskaya/kasko/">В рамках КАСКО</a></li>
                  <li><a href="/avtotovarovedcheskaya/sudebnyj-raschet/">Судебный или внесудебный расчёт</a></li>
                  <li><a href="/avtotovarovedcheskaya/osago-repair/">После ремонта по ОСАГО</a></li>
                  <li><a href="/avtotovarovedcheskaya/posle-remonta-sto/">После ремонта в СТО</a></li>
                  <li><a href="/avtotovarovedcheskaya/otsenka-kachestva-ts/">Оценка качества ТС</a></li>
                </ul>
              </div>

              <!-- Товароведческая -->
              <div class="header__mega-content__panel" data-category="tovar">
                <a href="/tovarovedcheskaya/" class="header__mega-content__title-link">Товароведческая экспертиза</a>
                <p class="header__mega-content__desc">Транспортные средства, строительные товары, машины и оборудование</p>
                <ul class="header__mega-content__list">
                  <li><a href="/tovarovedcheskaya/transportnye-sredstva/">Транспортные средства</a></li>
                  <li><a href="/tovarovedcheskaya/stroitelnye-tovary/">Строительные товары</a></li>
                  <li><a href="/tovarovedcheskaya/oborudovanie/">Машины и оборудование</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Цены -->
      <a href="/ceny/" class="header__nav-link" data-page="prices">Цены</a>

      <!-- Блог -->
      <a href="/blog/" class="header__nav-link">Блог</a>

      <!-- О компании — Dropdown -->
      <div class="header__nav-dropdown header__nav-dropdown--simple" data-dropdown="about">
        <button class="header__nav-link header__nav-link--dropdown" aria-expanded="false" aria-controls="dropdown-about">
          О компании
          <svg class="header__nav-arrow" viewBox="0 0 12 8" fill="none">
            <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <div class="header__simple-menu" id="dropdown-about" role="menu">
          <a href="/o-kompanii/" class="header__simple-menu__item" role="menuitem">
            <span class="header__simple-menu__title">О компании</span>
          </a>
          <a href="/diplomy/" class="header__simple-menu__item" role="menuitem">
            <span class="header__simple-menu__title">Дипломы</span>
          </a>

          <div class="header__simple-menu__divider"></div>
          <a href="/politika/" class="header__simple-menu__item header__simple-menu__item--small" role="menuitem">
            <span class="header__simple-menu__title">Политика конфиденциальности</span>
          </a>
          <a href="/oferta/" class="header__simple-menu__item header__simple-menu__item--small" role="menuitem">
            <span class="header__simple-menu__title">Публичная оферта</span>
          </a>
        </div>
      </div>
    </nav>

    <!-- Phone Button (Desktop) -->
    <a href="tel:+79059830969" class="header__cta-phone">
      <svg class="header__cta-phone__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
      </svg>
      <span class="header__cta-phone__text">+7 (905) 983-09-69</span>
    </a>

    <!-- Burger Button (Mobile) -->
    <button class="header__burger" aria-label="Открыть меню" aria-expanded="false">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>

  <!-- Mobile Menu Overlay -->
  <div class="header__menu-overlay"></div>

  <!-- Mobile Menu Panel -->
  <div class="header__menu-panel">
    <nav class="header__menu-nav">

      <!-- Автотехническая экспертиза -->
      <div class="header__menu-category">
        <div class="header__menu-category__header">
          <span class="header__menu-category__title">Автотехническая</span>
          <a href="/avtotehnicheskaya/" class="header__menu-category__all">Все</a>
        </div>
        <ul class="header__menu-category__list">
          <li><a href="/avtotehnicheskaya/obstoyatelstva-dtp/">Обстоятельства ДТП</a></li>
          <li><a href="/avtotehnicheskaya/tekhnicheskoe-sostoyanie/">Техническое состояние ТС</a></li>
          <li><a href="/avtotehnicheskaya/sledy/">Следы на ТС и месте ДТП</a></li>
          <li><a href="/avtotehnicheskaya/video-zvuk/">Криминалистическая экспертиза видео- и звукозаписей</a></li>
        </ul>
      </div>

      <!-- Автотовароведческая экспертиза -->
      <div class="header__menu-category">
        <div class="header__menu-category__header">
          <span class="header__menu-category__title">Автотовароведческая</span>
          <a href="/avtotovarovedcheskaya/" class="header__menu-category__all">Все</a>
        </div>
        <ul class="header__menu-category__list">
          <li><a href="/avtotovarovedcheskaya/osago/">В рамках ОСАГО</a></li>
          <li><a href="/avtotovarovedcheskaya/kasko/">В рамках КАСКО</a></li>
          <li><a href="/avtotovarovedcheskaya/sudebnyj-raschet/">Судебный или внесудебный расчёт</a></li>
          <li><a href="/avtotovarovedcheskaya/osago-repair/">После ремонта по ОСАГО</a></li>
          <li><a href="/avtotovarovedcheskaya/posle-remonta-sto/">После ремонта в СТО</a></li>
          <li><a href="/avtotovarovedcheskaya/otsenka-kachestva-ts/">Оценка качества ТС</a></li>
        </ul>
      </div>

      <!-- Товароведческая экспертиза -->
      <div class="header__menu-category">
        <div class="header__menu-category__header">
          <span class="header__menu-category__title">Товароведческая</span>
          <a href="/tovarovedcheskaya/" class="header__menu-category__all">Все</a>
        </div>
        <ul class="header__menu-category__list">
          <li><a href="/tovarovedcheskaya/transportnye-sredstva/">Транспортные средства</a></li>
          <li><a href="/tovarovedcheskaya/stroitelnye-tovary/">Строительные товары</a></li>
          <li><a href="/tovarovedcheskaya/oborudovanie/">Машины и оборудование</a></li>
        </ul>
      </div>

      <!-- Разделитель -->
      <div class="header__menu-divider"></div>

      <!-- Прямые ссылки -->
      <a href="/blog/" class="header__menu-link">Блог</a>
      <a href="/ceny/" class="header__menu-link">Цены</a>

      <!-- О компании -->
      <div class="header__menu-accordion">
        <button class="header__menu-accordion__toggle" aria-expanded="false">
          <span>О компании</span>
          <svg class="header__menu-accordion__arrow" viewBox="0 0 12 8" fill="none">
            <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <div class="header__menu-accordion__content">
          <a href="/o-kompanii/" class="header__menu-accordion__item">О компании</a>
          <a href="/diplomy/" class="header__menu-accordion__item">Дипломы</a>
          <div class="header__menu-accordion__sub-divider"></div>
          <a href="/politika/" class="header__menu-accordion__item header__menu-accordion__item--small">Политика конфиденциальности</a>
          <a href="/oferta/" class="header__menu-accordion__item header__menu-accordion__item--small">Публичная оферта</a>
        </div>
      </div>

      <!-- Контакты -->
      <a href="/kontakty/" class="header__menu-link header__menu-link--cta">Контакты</a>

      <!-- Phone -->
      <a href="tel:+79059830969" class="header__menu-phone">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
        </svg>
        <span>+7 (905) 983-09-69</span>
      </a>
    </nav>
  </div>
</header>
