# -*- coding: utf-8 -*-
import os

BASE = r'C:\Users\Анна\IdeaProjects\expmy'

# Правильный head
HEAD = """<!DOCTYPE html>
<html lang="ru">
<head>
  <base href="/">
  
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <meta charset="UTF-8">
  <!-- Yandex.Metrika counter -->
  <script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=103560259', 'ym');

    ym(103560259, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
  </script>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  <!-- /Yandex.Metrika counter -->

  <link rel="canonical" href="https://objektiv-expert.ru/tovarovedcheskaya/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Товароведческая экспертиза в Барнауле</title>
  <meta name="description" content="Товароведческая экспертиза: качество товаров, состав, маркировка, подделка. Экспертиза 19.1 и 19.2.">
  <meta property="og:title" content="Товароведческая экспертиза в Барнауле">
  <meta property="og:description" content="Товароведческая экспертиза: качество товаров, состав, маркировка, подделка.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://objektiv-expert.ru/tovarovedcheskaya/">
  <meta property="og:image" content="https://objektiv-expert.ru/assets/og-image-1200x630.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/components/header.css?v=9">
  <link rel="stylesheet" href="assets/css/components/footer.css?v=9">
  <link rel="stylesheet" href="assets/css/components/hero.css?v=9">
  <link rel="stylesheet" href="assets/css/components/main-page.css?v=9">
  <link rel="stylesheet" href="assets/css/components/marquee.css?v=9">
  <link rel="stylesheet" href="assets/css/components/sections.css?v=9">
  <link rel="stylesheet" href="assets/css/components/buttons.css?v=9">
  <link rel="stylesheet" href="assets/css/components/velocity-effects.css?v=9">
  <link rel="stylesheet" href="assets/css/components/3d-cards.css?v=9">
  <link rel="stylesheet" href="assets/css/main.css?v=9">
  <link rel="stylesheet" href="assets/css/motion.css?v=9">
  <link rel="stylesheet" href="assets/css/pages/vnesudebnaya.css?v=9">
  <link rel="stylesheet" href="assets/css/components/uni-steps.css?v=9">
  <link rel="stylesheet" href="assets/css/pages/tovarovedcheskaya.css?v=9">
"""

# Правильный tail (footer + JS)
TAIL = """  </div>
</main>

<footer class="footer">
  <div class="container footer__container">
    <div class="footer__main">
      <div class="footer__brand">
        <a href="/" class="footer__logo">
          <svg class="footer__logo-icon" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-width="2"/>
            <circle cx="16" cy="16" r="6" fill="currentColor" opacity="0.3"/>
            <circle cx="16" cy="16" r="3" fill="currentColor"/>
          </svg>
          <span class="footer__logo-text">Независимая экспертиза</span>
        </a>
        <p class="footer__tagline">Кабинет технических экспертиз в Барнауле</p>
        
        <address class="footer__contact-info">
          <a href="tel:+79059830969" class="footer__contact-link">+7 (905) 983-09-69</a>
          <a href="mailto:info@objektiv-expert.ru" class="footer__contact-link">info@objektiv-expert.ru</a>
          <p class="footer__address">г. Барнаул, пер. Прудской, д. 69а, оф. 67</p>
          <p class="footer__hours">Пн–Пт: 9:00–17:00</p>
        </address>

        <div class="footer__actions">
          <a href="kontakty/" class="footer__cta">Записаться на консультацию</a>
          <div class="footer__messengers">
            <a href="https://wa.me/79059830969" target="_blank" rel="noopener noreferrer" class="footer__mess-btn" aria-label="WhatsApp">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>
            <a href="https://t.me/+79059830969" target="_blank" rel="noopener noreferrer" class="footer__mess-btn" aria-label="Telegram">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.479.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
            </a>
          </div>
        </div>
      </div>
      <div class="footer__nav-grid">
        <div class="footer__nav-section">
          <h3 class="footer__nav-title">Экспертизы</h3>
          <ul class="footer__nav-list">
            <li><a href="avtotehnicheskaya/">Автотехническая</a></li>
            <li><a href="avtotovarovedcheskaya/">Автотовароведческая</a></li>
            <li><a href="tovarovedcheskaya/">Товароведческая</a></li>
          </ul>
        </div>
        <div class="footer__nav-section">
          <h3 class="footer__nav-title">Форматы</h3>
          <ul class="footer__nav-list">
            <li><a href="sudebnaya/">Судебная</a></li>
            <li><a href="vnesudebnaya/">Внесудебная</a></li>
            <li><a href="recenziya/">Рецензия</a></li>
          </ul>
        </div>
        <div class="footer__nav-section">
          <h3 class="footer__nav-title">Информация</h3>
          <ul class="footer__nav-list">
            <li><a href="o-kompanii/">О компании</a></li>
            <li><a href="eksperty/">Эксперты</a></li>
            <li><a href="ceny/">Цены</a></li>
            <li><a href="faq/">FAQ</a></li>
            <li><a href="kontakty/">Контакты</a></li>
          </ul>
        </div>
        <div class="footer__nav-section">
          <h3 class="footer__nav-title">Документы</h3>
          <ul class="footer__nav-list">
            <li><a href="politika/">Политика конфиденциальности</a></li>
            <li><a href="oferta/">Публичная оферта</a></li>
            <li><a href="https://reestr.roscert.ru/rtl/t/286" target="_blank" rel="noopener noreferrer">Реестр экспертов</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer__bottom">
      <p class="footer__copy">© 2026 Независимая экспертиза</p>
      <p class="footer__legal-info">ИНН 222263914729 · ОГРН 322220200101922</p>
    </div>
  </div>
</footer>

  <script src="assets/js/lib/utils.js" defer></script>
  <script src="assets/js/modules/burger.js" defer></script>
  <script src="assets/js/modules/faq.js" defer></script>
  <script src="assets/js/modules/tabs.js" defer></script>
  <script src="assets/js/modules/smooth-scroll.js" defer></script>
  <script src="assets/js/main.js" defer></script>
  <script src="assets/js/modules/scroll-animations.js" defer></script>
  <script src="assets/js/modules/path-utils.js" defer></script>
  <script src="assets/js/modules/components.js" defer></script>
  <script src="assets/js/modules/motion-injector.js" defer></script>
</body>
</html>
"""

# Файлы tovarovedcheskaya для исправления
files = [
    'tovarovedcheskaya/index.html',
    'tovarovedcheskaya/transportnye-sredstva/index.html',
    'tovarovedcheskaya/stroitelnye-tovary/index.html',
    'tovarovedcheskaya/oborudovanie/index.html',
]

for f in files:
    path = os.path.join(BASE, f)
    # Читаем как binary, чтобы сохранить body
    with open(path, 'rb') as fh:
        raw = fh.read()
    
    # Конвертируем из cp1251 в utf-8 (битая кодировка)
    try:
        text = raw.decode('cp1251')
    except:
        text = raw.decode('utf-8', errors='replace')
    
    # Извлекаем body (между </head> и концом файла)
    # Ищем начало body контента после сломанного head
    # Формат: <!DOCTYPE html>\n<html lang="ru">\n<head>`n  \n  ...content...
    # Нам нужно найти первый <link rel="stylesheet" который идёт после </head>
    
    # Ищем начало body контента — первый <section>
    body_start = text.find('<section')
    if body_start == -1:
        print(f'ERROR: Не найден <section> в {f}')
        continue
    
    body_content = text[body_start:]
    
    # Собираем исправленный файл
    fixed = HEAD + '\n\n' + body_content + '\n\n' + TAIL
    
    # Записываем как UTF-8 без BOM
    with open(path, 'w', encoding='utf-8') as fh:
        fh.write(fixed)
    
    print(f'FIXED: {f}')

print('Done!')
