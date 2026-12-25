<?php require_once __DIR__ . '/../../article-helper.php'; $article = new ArticleHelper('Расчёт ущерба после ДТП — как проверить', 'Проверка расчёта ущерба после ДТП: независимая экспертиза, сравнение со страховой.'); $article->setCategory('Авто'); ?>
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

  <link rel="canonical" href="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/raschet-ushcherba-posle-dtp/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Расчёт ущерба после ДТП: две методики, две даты, две цифры — Объектив-Эксперт</title>
  <meta name="description" content="Почему после ДТП в расчёте ущерба две разные цифры? Единая методика ОСАГО vs рыночная оценка для взыскания с виновника. Разбираем даты, износ и когда какая применяется.">
  <meta property="og:title" content="Расчёт ущерба после ДТП: две методики, две даты, две цифры">
  <meta property="og:description" content="Почему после ДТП в расчёте ущерба две разные цифры? Единая методика ОСАГО vs рыночная оценка для взыскания с виновника.">
  <meta property="og:type" content="article">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/raschet-ushcherba-posle-dtp/">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Расчёт ущерба после ДТП: две методики, две даты, две цифры",
  "description": "Почему после ДТП в расчёте ущерба две разные цифры? Единая методика ОСАГО vs рыночная оценка для взыскания с виновника.",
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
      "name": "Расчёт ущерба после ДТП: две методики, две даты, две цифры",
      "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/raschet-ushcherba-posle-dtp/"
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
  <?php $related->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО', 'auto'); ?>
    <?php $related->add('blog/kasko-ne-zaplatila-polnuyu-summu/', 'Страховая по КАСКО не заплатила полную сумму', 'auto'); ?>
    <?php $related->add('blog/kak-rasschitat-utsg/', 'Как рассчитать УТСГ', 'auto'); ?>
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
        <h1 class="article-hero__title">Расчёт ущерба после ДТП: две методики, две даты, две цифры</h1>
      </div>
    </section>

    <!-- Content -->
    <article class="article-content">
      <div class="container">

        <!-- TOC -->
        <div class="article-toc">
          <h3 class="article-toc__title">Содержание</h3>
          <ul class="article-toc__list">
            <li class="article-toc__item"><a href="#toc-1" class="article-toc__link">1. Контур первый: спор со страховой (ОСАГО)</a></li>
            <li class="article-toc__item"><a href="#toc-2" class="article-toc__link">2. Контур второй: требование к виновнику (вне ОСАГО)</a></li>
            <li class="article-toc__item"><a href="#toc-3" class="article-toc__link">3. Почему две цифры — это не подлог</a></li>
          </ul>
        </div>

        <!-- Intro -->
        <p>После ДТП почти каждый владелец автомобиля получает на руки две цифры: стоимость ремонта <strong>с учётом износа</strong> и <strong>без учёта износа</strong>. Разница между ними — десятки, а то и сотни тысяч рублей. Возникает закономерный вопрос: какая цифра правильная и на какую ссылаться в претензии или иске.</p>
        <p>Однозначного ответа нет — потому что правильных ответа два, и каждый действует в своём контуре.</p>

        <!-- Section 1 -->
        <h2 id="toc-1">Контур первый: спор со страховой (ОСАГО)</h2>
        <p>Если виновник ДТП застрахован, требование предъявляется к его страховщику, и расчёт ведётся строго по <strong>Единой методике Банка России</strong>. Действующая редакция утверждена Положением ЦБ РФ от 04.03.2021 № 755-П (она заменила прежнее Положение № 432-П от 19.09.2014); Указанием ЦБ от 14.05.2026 № 7352-У внесены существенные изменения, вступившие в силу 11 июля 2026 года.</p>
        <p>Ключевые правила расчёта по Единой методике:</p>
        <ul>
          <li><strong>Дата расчёта — всегда дата ДТП.</strong> Это прямо закреплено пунктом 3.3 Методики: размер расходов определяется на дату происшествия с учётом цен региона, где оно произошло. Никакой другой даты по ОСАГО не существует.</li>
          <li><strong>Состав расходов:</strong> ремонтные работы + материалы + запчасти. Формула — С = Рр + Рм + Рзч. Работы считаются через нормо-часы, запчасти — по справочникам РСА, результат округляется до сотен рублей.</li>
          <li><strong>Износ.</strong> По общему правилу пункта 19 статьи 12 закона об ОСАГО стоимость заменяемых запчастей считается <strong>с учётом износа</strong>, но износ не может начисляться свыше 50% их стоимости. При этом изношенность конкретной детали может быть снижена, если она недавно менялась и у владельца сохранился подтверждающий документ.</li>
          <li><strong>Без износа — в режиме ремонта.</strong> Для легковых автомобилей, принадлежащих гражданам и ИП, страховое возмещение по умолчанию оказывается в форме организованного ремонта (пункт 15.1 статьи 12 закона об ОСАГО) — и тогда запчасти оплачиваются полностью, без скидки на износ. Если страховщик не организовал ремонт, потерпевший вправе требовать убытки в размере действительной стоимости ремонта без учёта износа.</li>
        </ul>
        <blockquote>
          <p>«По ОСАГО расчёт ведётся строго по Единой методике ЦБ: дата ДТП, справочники РСА, износ до 50%. Это единственный допустимый контур для спора со страховой.»</p>
        </blockquote>

        <!-- Section 2 -->
        <h2 id="toc-2">Контур второй: требование к виновнику (вне ОСАГО)</h2>
        <p>Здесь действует другая логика. ОСАГО — это способ облегчить положение виновника, но не способ ограничить ��рава потерпевшего. Конституционный Суд РФ в постановлении от 10.03.2017 № 6-П подтвердил: потерпевший вправе требовать с виновника <strong>разницу между фактическим ущербом и страховым возмещением</strong>, а ущерб определяется по рыночным ценам <strong>без учёта износа</strong>.</p>
        <p>Верховный Суд РФ в постановлении Пленума от 08.11.2022 № 31 разъяснил (пункты 63–65): с застрахованного причинителя вреда взыскивается разница между фактическим размером ущерба и <strong>надлежащим</strong> размером страхового возмещения. А в 2025 году Верховный Суд прямо указал: к деликтным отношениям виновника и потерпевшего Единая методика ОСАГО <strong>не применяется</strong> (определение Судебной коллегии по экономическим спорам от 03.10.2025 № 305-ЭС25-6005). Требовать от виновника расчёт «по справочникам РСА с износом» юридически некорректно.</p>
        <p>Практические следствия:</p>
        <ul>
          <li><strong>Дата расчёта другая.</strong> Вне рамок ОСАГО ущерб считается по рыночным ценам на дату проведения оценки (а по факту — дату, когда цены становятся актуальными для суда, то есть на момент взыскания). Поэтому в двух расчётах по одному делу даты будут разными, и это не ошибка.</li>
          <li><strong>Износ в претензии к виновнику не учитывается.</strong> Если виновник не застрахован или полис недействителен, возмещается весь ущерб целиком — по рыночным ценам, без износа.</li>
          <li><strong>УТС учитывается в обоих контурах</strong> — об этом отдельная статья.</li>
        </ul>

        <!-- Section 3 -->
        <h2 id="toc-3">Почему две цифры — это не подлог</h2>
        <p>Часто владельцы воспринимают «двойной расчёт» как манипуляцию. На деле это два разных юридических вопроса: сколько должна страховая (ответ — по Единой методике) и сколько в итоге потерял владелец (ответ — по рынку). Суд при споре с виновником устанавливает именно действительную стоимость ремонта по рыночным ценам региона — как разъяснено в пункте 65 Пленума № 31.</p>
        <p><strong>Вывод для владельца:</strong> если вы согласились на расчёт страховщика «с износом» и подписали соглашение о страховом возмещении — внимательно перечитайте его формулировки. Соглашение со страховой не лишает права на требования к виновнику, но важно, чтобы оно не содержало прямого отказа от претензий к третьим лицам.</p>

        <!-- CTA -->
        <div class="article-cta">
          <h3 class="article-cta__title">Нужна помощь?</h3>
          <p class="article-cta__desc">Рассчитаем ущерб без износа по рыночным ценам — для взыскания с виновника или страховой</p>
          <a href="/sudebnaya/" class="btn">Получить консультацию</a>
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
