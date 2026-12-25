<?php require_once __DIR__ . '/../../article-helper.php'; $article = new ArticleHelper('В ДТП виноваты не вы — но вменяют виновность', 'Реконструируем ДТП по следам, данным ЭБУ и видеорегистратора. Докажем, что вы не виноваты.'); $article->setCategory('Авто'); ?>
<?php require_once __DIR__ . '/../../related-articles-helper.php'; $related = new RelatedArticlesHelper(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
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
  <!-- /Yandex.Metrika counter -->

  <link rel="canonical" href="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/dtp-ne-vinovat-vmensyayut/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>В ДТП виноваты не вы — но вменяют виновность — Объектив-Эксперт</title>
  <meta name="description" content="Реконструируем ДТП по следам, данным ЭБУ и видеорегистратора. Докажем, что вы не виноваты.">
  <meta property="og:title" content="В ДТП виноваты не вы — но вменяют виновность">
  <meta property="og:description" content="Реконструируем ДТП по следам, данным ЭБУ и видеорегистратора. Докажем, что вы не виноваты.">
  <meta property="og:type" content="article">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/dtp-ne-vinovat-vmensyayut/">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "В ДТП виноваты не вы — но вменяют виновность",
  "description": "Реконструируем ДТП по следам, данным ЭБУ и видеорегистратора.",
  "datePublished": "2026-12-17",
  "author": {
    "@type": "Organization",
    "name": "Объектив-Эксперт"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Объектив-Эксперт",
    "logo": {
      "@type": "ImageObject",
      "url": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/logo.png"
    }
  }
}
  </script>

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Главная",
      "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Блог",
      "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "В ДТП виноваты не вы — но вменяют виновность",
      "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/dtp-ne-vinovat-vmensyayut/"
    }
  ]
}
  </script>

  <link rel="stylesheet" href="/assets/css/components/header.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/footer.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/hero.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/main-page.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/marquee.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/sections.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/buttons.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/velocity-effects.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/3d-cards.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/blog.css?v=1">
  <link rel="stylesheet" href="/assets/css/main.css?v=9">
  <link rel="stylesheet" href="/assets/css/motion.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/related-articles.css?v=1">
  <?php $related->add('blog/ekspertiza-skorosti-pri-dtp/', 'Экспертиза скорости автомобиля при ДТП', 'auto'); ?>
    <?php $related->add('blog/vozmozhnost-izbezhat-dtp/', 'Была ли возможность избежать ДТП', 'auto'); ?>
    <?php $related->add('blog/ne-uspel-zatormozhit/', 'Не успел затормозить — как доказать что не виноват', 'auto'); ?>
    <?php $article->render(); ?>
</head>
<body>
  <?php include __DIR__ . '/../../components/header.php'; ?>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>

  <main id="main-content">

    <!-- Hero -->
    <section class="article-hero">
      <div class="container">
        <div class="article-hero__meta">
          <span class="article-hero__category article-hero__category--auto">Авто</span>
          <span class="article-hero__date">17.12.2026</span>
        </div>
        <h1 class="article-hero__title">В ДТП виноваты не вы — но вменяют виновность</h1>
      </div>
    </section>

    <!-- Content -->
    <article class="article-content">
      <div class="container">

        <!-- TOC -->
        <div class="article-toc">
          <h3 class="article-toc__title">Содержание</h3>
          <ul class="article-toc__list">
            <li class="article-toc__item"><a href="#toc-1" class="article-toc__link">1. Как реконструируем ДТП</a></li>
            <li class="article-toc__item"><a href="#toc-2" class="article-toc__link">2. Данные ЭБУ как доказательство</a></li>
            <li class="article-toc__item"><a href="#toc-3" class="article-toc__link">3. Видеорегистратор в суде</a></li>
          </ul>
        </div>

        <!-- Section 1 -->
        <h2 id="toc-1">Как реконструируем ДТП</h2>
        <p>Реконструкция ДТП — это восстановление картины происшествия на основе объективных данных. Мы анализируем <strong>следы на дороге</strong>, <strong>повреждения транспортных средств</strong>, <strong>данные электронного блока управления</strong> и <strong>записи видеорегистратора</strong>.</p>
        <p>Каждый элемент дает конкретные данные: скорость, траекторию, время реакции, направление удара. На основе этих данных мы строим <strong>научно обоснованную модель ДТП</strong>.</p>
        <blockquote>
          <p>«Следы на дороге и повреждения ТС — это объективные данные, которые не врут. Они показывают, как произошло столкновение, независимо от показаний водителей.»</p>
        </blockquote>
        <p>Мы используем <strong>методики Минюста РФ</strong> и физические законы для расчета скорости, тормозного пути и возможности избежать столкновения.</p>

        <!-- Section 2 -->
        <h2 id="toc-2">Данные ЭБУ как доказательство</h2>
        <p>Электронный блок управления (ЭБУ) автомобиля записывает <strong>скорость, обороты двигателя, положение педалей</strong> и <strong>срабатывание подушек безопасности</strong> за несколько секунд до ДТП.</p>
        <p>Эти данные — <strong>наиболее объективное доказательство</strong>, которое невозможно подделать или исказить. ЭБУ показывает:</p>
        <ul>
          <li><strong>Скорость движения</strong> в момент столкновения</li>
          <li><strong>Были ли нажаты тормоз</strong> и руль до удара</li>
          <li><strong>Время реакции водителя</strong> на опасную ситуацию</li>
          <li><strong>Работали ли световые приборы</strong> (фары, поворотники)</li>
        </ul>
        <p>По нашим данным, в <strong>80% случаев</strong> данные ЭБУ полностью опровергают показания виновника ДТП.</p>

        <!-- Section 3 -->
        <h2 id="toc-3">Видеорегистратор в суде</h2>
        <p>Запись видеорегистратора — <strong>дополнительное доказательство</strong>, которое помогает восстановить картину ДТП. Но не все записи принимаются судом.</p>
        <p>Для принятия записи судом необходимо:</p>
        <ol>
          <li><strong>Подтвердить подлинность</strong> — запись без монтажа, с метаданными</li>
          <li><strong>Согласовать с судом</strong> — ходатайство о приобщении записи</li>
          <li><strong>Провести экспертизу</strong> — расшифровка и анализ записи экспертом</li>
        </ol>
        <p>Наш центр проводит <strong>экспертную расшифровку</strong> записей видеорегистратора: определяем скорость, траекторию, время реакции и возможность избежать ДТП.</p>

        <!-- CTA -->
        <div class="article-cta">
          <h3 class="article-cta__title">Нужна помощь?</h3>
          <p class="article-cta__desc">Реконструируем ДТП и докажем вашу невиновность</p>
          <a href="/kontakty/" class="btn">Получить консультацию</a>
        </div>

      </div>
    </article>

      <?php $related->render(); ?>

  </main>

  <?php include __DIR__ . '/../../components/footer.php'; ?>

  <script src="/assets/js/lib/utils.js" defer></script>
  <script src="/assets/js/modules/burger.js" defer></script>
  <script src="/assets/js/modules/smooth-scroll.js" defer></script>
  <script src="/assets/js/modules/scroll-animations.js" defer></script>
  <script src="/assets/js/modules/path-utils.js" defer></script>
  <script src="/assets/js/main.js" defer></script>
  <script src="/assets/js/modules/motion-injector.js" defer></script>
</body>
</html>
