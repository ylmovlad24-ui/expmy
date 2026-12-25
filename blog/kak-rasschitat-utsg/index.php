<?php require_once __DIR__ . '/../../article-helper.php'; $article = new ArticleHelper('Как рассчитать УТСГ — утрату товарной стоимости', 'Расчёт утраты товарной стоимости автомобиля после ремонта. Проверка расчёта страховой.'); $article->setCategory('Авто'); ?>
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

  <link rel="canonical" href="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/kak-rasschitat-utsg/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Утрата товарной стоимости (УТС): как рассчитать и взыскать — Объектив-Эксперт</title>
  <meta name="description" content="Утрата товарной стоимости автомобиля после ДТП: кто платит, как рассчитать УТС, порядок действий со страховой и виновником. Разбираем методики и сроки.">
  <meta property="og:title" content="Утрата товарной стоимости (УТС): как рассчитать и взыскать">
  <meta property="og:description" content="Утрата товарной стоимости автомобиля после ДТП: кто платит, как рассчитать УТС, порядок действий со страховой и виновником.">
  <meta property="og:type" content="article">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/kak-rasschitat-utsg/">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Утрата товарной стоимости (УТС): как рассчитать и взыскать",
  "description": "Утрата товарной стоимости автомобиля после ДТП: кто платит, как рассчитать УТС, порядок действий со страховой и виновником.",
  "datePublished": "2026-12-20",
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
      "name": "Утрата товарной стоимости (УТС): как рассчитать и взыскать",
      "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/kak-rasschitat-utsg/"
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
  <?php $related->add('blog/kasko-ne-zaplatila-polnuyu-summu/', 'Страховая по КАСКО не заплатила полную сумму', 'auto'); ?>
    <?php $related->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО', 'auto'); ?>
    <?php $related->add('blog/raschet-ushcherba-posle-dtp/', 'Расчёт ущерба после ДТП', 'auto'); ?>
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
          <span class="article-hero__date">20.12.2026</span>
        </div>
        <h1 class="article-hero__title">Утрата товарной стоимости (УТС): как рассчитать и взыскать</h1>
      </div>
    </section>

    <!-- Content -->
    <article class="article-content">
      <div class="container">

        <!-- TOC -->
        <div class="article-toc">
          <h3 class="article-toc__title">Содержание</h3>
          <ul class="article-toc__list">
            <li class="article-toc__item"><a href="#toc-1" class="article-toc__link">1. Что такое УТС и когда её рассчитывают</a></li>
            <li class="article-toc__item"><a href="#toc-2" class="article-toc__link">2. Кто платит УТС</a></li>
            <li class="article-toc__item"><a href="#toc-3" class="article-toc__link">3. Порядок действий</a></li>
            <li class="article-toc__item"><a href="#toc-4" class="article-toc__link">4. Что учесть при заказе экспертизы</a></li>
          </ul>
        </div>

        <!-- Intro -->
        <p>Утрата товарной стоимости (УТС) — это то, насколько дешевле стал автомобиль именно потому, что он побывал в аварии и прошёл кузовной ремонт. Даже безупречно выполненный ремонт не возвращает машине прежнюю цену: сведения о ДТП остаются в истории, заводская окраска не восстанавливается.</p>
        <p>УТС — не «доплата из жалости» и не упущенная выгода. Верховный Суд РФ в постановлении Пленума от 08.11.2022 № 31 (пункт 40) прямо отнёс её к <strong>реальному ущербу</strong>. А реальный ущерб возмещается по общим правилам Гражданского кодекса: статья 15, статьи 1064 и 1072 ГК РФ.</p>

        <!-- Section 1 -->
        <h2 id="toc-1">Что такое УТС и когда её рассчитывают</h2>
        <p>Расчёт УТС ведут по одной из методик, признаваемых в судебной практике:</p>
        <ul>
          <li><strong>Методические рекомендации Минюста России</strong> — основной инструмент судебных экспертов.</li>
          <li><strong>Методика Хальбгевакса (РД 37.009.015-98)</strong> — исторически чаще для иномарок.</li>
          <li><strong>Единая методика ЦБ</strong> (в её составе есть порядок определения УТС для целей страхового возмещения).</li>
        </ul>
        <p>Все методики имеют общую логику ограничений. По методике Минюста УТС, как правило, не рассчитывается, если с даты выпуска прошло более пяти лет, а эксплуатационный износ превышает 35%; по методике Хальбгевакса — износ более 40%. Кроме того, УТС не определяется, если машина до аварии уже ремонтировалась по тем же элементам, имела следы прежних аварий или коррозии, а также при полной гибели автомобиля — в этом случае возмещение считается иначе (как рыночная стоимость за вычетом годных остатков, пункт 43 Пленума № 31).</p>
        <p><strong>Условный пример для понимания механики</strong> (цифры иллюстративные): по методике Минюста для каждого повреждённого элемента подбирается коэффициент (замена детали, окраска, ремонт геометрии — у каждого свой процент). Сумма коэффициентов умножается на стоимость автомобиля до ДТП. Если сумма коэффициентов составила 2,4% при цене машины 1 200 000 рублей — УТС около 28 800 рублей. Для массовых легковых автомобилей типичные суммы УТС — от 10 до 50 тысяч рублей, для премиальных могут превышать 100 тысяч.</p>

        <!-- Section 2 -->
        <h2 id="toc-2">Кто платит УТС</h2>
        <p>Здесь самая частая ошибка владельцев. Правильная цепочка такая:</p>
        <ol>
          <li><strong>Сначала — страховщик виновника.</strong> УТС входит в страховое возмещение в пределах лимита 400 000 рублей на каждого потерпевшего (статья 7 закона об ОСАГО). Причём пункты 40 и 50 Пленума № 31 прямо разъясняют: УТС подлежит возмещению <strong>даже тогда, когда страховая организовала ремонт на СТО</strong> — ремонт восстанавливает техническое состояние, но не цену. Требование нужно заявить письменно: автоматически УТС никто не платит.</li>
          <li><strong>С виновника — только то, что вышло за лимит.</strong> Страховая сумма исчерпана ремонтом — остаток, включая неп��крытую УТС, взыскивается с причинителя вреда (статьи 15, 1064, 1072 ГК РФ, пункт 63 Пленума № 31).</li>
        </ol>
        <p>Если страховая выплатила меньше, чем должна была, переложить её недоплату на виновника не получится: суд взыщет с виновника только разницу между фактическим ущербом и <strong>надлежащим</strong> страховым возмещением (пункт 65 Пленума № 31). Поэтому спор «страховая недоплатила» — это всегда отдельная линия против страховщика.</p>
        <blockquote>
          <p>«УТС входит в лимит 400 000 рублей вместе с ремонтом. Если ремонт „съел" всю страховую сумму — остаток УТС взыскивайте с виновника.»</p>
        </blockquote>

        <!-- Section 3 -->
        <h2 id="toc-3">Порядок действий</h2>
        <p><strong>По линии страховой:</strong> заявление о возмещении УТС → при отказе или занижении — претензия (ответ на неё по ОСАГО — 10 календарных дней) → финансовый уполномоченный (для споров по ОСАГО обращение обязательно независимо от суммы, закон № 123-ФЗ) → суд. Срок исковой давности — три года.</p>
        <p><strong>По линии виновника:</strong> оценка с расчётом УТС → письменная претензия (закон её формально не обязывает, но она фиксирует досудебный порядок и серьёзность намерений) → иск в суд по месту жительства ответчика.</p>

        <!-- Section 4 -->
        <h2 id="toc-4">Что учесть при заказе экспертизы</h2>
        <p>УТС — часть того же расчёта ущерба, что и стоимость ремонта. Заказывать «отдельную экспертизу только на УТС» после подписанного соглашения со страховой — путь к спору о допустимости. Считайте всё сразу, на одном осмотре, по одной методике.</p>

        <!-- CTA -->
        <div class="article-cta">
          <h3 class="article-cta__title">Нужна помощь?</h3>
          <p class="article-cta__desc">Рассчитаем УТС вместе со стоимостью ремонта — чтобы взыскать максимум со страховой или виновника</p>
          <a href="/avtotovarovedcheskaya/osago/" class="btn">Получить консультацию</a>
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
