<?php require_once __DIR__ . '/../geoip-helper.php'; $geo = new GeoIPHelper('Автотовароведческая экспертиза', 'Автотовароведческая экспертиза: стоимость ТС, ремонт, УТС, износ. В рамках ОСАГО и КАСКО. Судебная и внесудебная.'); ?>
<?php require_once __DIR__ . '/../faq-helper.php'; $faq = new FAQHelper(); ?>
<?php require_once __DIR__ . '/../service-articles-helper.php'; $serviceArticles = new ServiceArticlesHelper(); ?>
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

  <?php $geo->renderHead(); ?>
  <link rel="stylesheet" href="/assets/css/components/header.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/footer.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/hero.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/main-page.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/marquee.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/sections.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/buttons.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/velocity-effects.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/3d-cards.css?v=9">
  <link rel="stylesheet" href="/assets/css/main.css?v=9">
  <link rel="stylesheet" href="/assets/css/motion.css?v=9">
  <link rel="stylesheet" href="/assets/css/pages/vnesudebnaya.css?v=9">
  <link rel="stylesheet" href="/assets/css/components/uni-steps.css?v=9">
  <link rel="stylesheet" href="/assets/css/pages/avtotech-common.css?v=1">
  <link rel="stylesheet" href="/assets/css/components/service-articles.css?v=1">

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": "Автотовароведческая экспертиза — Независимая экспертиза",
  "description": "Судебная автотовароведческая экспертиза: качество ТС, соответствие описанию, последствия ДТП, ремонт. 3 вида САТЭ.",
  "telephone": "+79059830969",
  "email": "info@xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "пер. Прудской, д. 69а, оф. 67",
    "postalCode": "656049",
    "addressLocality": "Барнаул",
    "addressCountry": "RU"
  },
  "openingHours": "Mo-Fr 09:00-17:00",
  "areaServed": {
    "@type": "City",
    "name": "Барнаул"
  }
}
  </script>
  <?php $faq->render(); ?>
</head>
<body>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <?php include __DIR__ . '/../components/header.php'; ?>
  <?php $geo->renderBanner(); ?>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  
  
  

  <main id="main-content">

    <!-- 1. Hero (нулевой блок) -->
    <section class="vnesud-hero reveal-entrance">
      <div class="container vnesud-hero__inner">
        <div class="vnesud-hero__text">
          <h1 class="vnesud-hero__title">Автотовароведческая экспертиза в Барнауле</h1>
          <p class="vnesud-hero__badge">Специальность 13.4 — стоимость ТС, ремонт, УТС, износ, качество · Судебная и внесудебная</p>
          <div class="vnesud-hero__actions">
            <a href="kontakty/" class="btn btn--primary">Получить консультацию</a>
            <a href="#directions" class="vnesud-hero__link">Виды экспертизы ></a>
          </div>
        </div>

        <!-- Принципы работы — карточки в hero -->
        <div class="vnesud-hero-principles">
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <h3 class="vnesud-hero-principle__title">Объективность</h3>
            <p class="vnesud-hero-principle__desc">Не представляем ни одну из сторон — заключение основано на методиках ЦБ РФ и Минюста, а не на чьих-либо интересах</p>
          </div>
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            <h3 class="vnesud-hero-principle__title">Всесторонность</h3>
            <p class="vnesud-hero-principle__desc">Анализируем все аспекты: стоимость, УТС, комплектность, износ, страховое возмещение — чтобы ни один вопрос не остался без ответа</p>
          </div>
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <h3 class="vnesud-hero-principle__title">Полнота</h3>
            <p class="vnesud-hero-principle__desc">Фиксируем всё: осмотры, расчёты, фототаблицы — чтобы ни у кого не осталось вопросов к нашему заключению</p>
          </div>
          <div class="vnesud-hero-principle vnesud-hero-principle--highlight">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <h3 class="vnesud-hero-principle__title">Эксперты в реестре Минюста</h3>
            <p class="vnesud-hero-principle__desc">Наши эксперты аттестованы по специальности 13.4 согласно Приказу Минюста № 237 — это гарантирует право на проведение судебных экспертиз</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Visual divider -->
    <div class="vnesud-divider">
      <div class="container">
        <div class="vnesud-divider__line"></div>
      </div>
    </div>

    <!-- 2. Задачи экспертизы -->
    <section class="vnesud-section reveal">
      <div class="container">
        <h2 class="vnesud-section__title">Задачи экспертизы</h2>
        <p class="vnesud-section__subtitle">Экспертиза по специальности 13.4 решает широкий круг задач — от определения стоимости до установления характера дефектов</p>
        <div class="vnesud-task-groups">
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Стоимость и ущерб</h3>
              <span class="vnesud-task-group__count">4 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">1</span><span class="task-item__text">Какова рыночная стоимость транспортного средства?</span></li>
              <li class="task-item"><span class="task-item__num">2</span><span class="task-item__text">Какова стоимость восстановительного ремонта?</span></li>
              <li class="task-item"><span class="task-item__num">3</span><span class="task-item__text">Каков размер утраты товарной стоимости (УТС)?</span></li>
              <li class="task-item"><span class="task-item__num">4</span><span class="task-item__text">Какова стоимость годных остатков?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--blue">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Качество и дефекты</h3>
              <span class="vnesud-task-group__count">4 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">5</span><span class="task-item__text">Какие дефекты имеет транспортное средство?</span></li>
              <li class="task-item"><span class="task-item__num">6</span><span class="task-item__text">Каков характер дефектов — заводской или эксплуатационный?</span></li>
              <li class="task-item"><span class="task-item__num">7</span><span class="task-item__text">Какова причина возникновения дефектов?</span></li>
              <li class="task-item"><span class="task-item__num">8</span><span class="task-item__text">Есть ли причинная связь между событием и повреждениями?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--purple">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Комплектация и соответствие</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">9</span><span class="task-item__text">Соответствует ли ТС заявленной комплектации?</span></li>
              <li class="task-item"><span class="task-item__num">10</span><span class="task-item__text">Использованы ли оригинальные запчасти при ремонте?</span></li>
              <li class="task-item"><span class="task-item__num">11</span><span class="task-item__text">Соответствует ли ремонт технологии и протоколу?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--red">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Страховые расчёты</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">12</span><span class="task-item__text">Правильно ли рассчитана стоимость восстановительного ремонта?</span></li>
              <li class="task-item"><span class="task-item__num">13</span><span class="task-item__text">Достаточно ли страхового возмещения для ремонта?</span></li>
              <li class="task-item"><span class="task-item__num">14</span><span class="task-item__text">Обоснован ли размер страхового возмещения?</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <?php include __DIR__ . '/components/avtotovarovedcheskaya-common/kak-issleduetsya.php'; ?>

    <?php include __DIR__ . '/components/avtotovarovedcheskaya-common/ishodnye-danniye.php'; ?>
        <div class="vnesud-objects-grid">
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">ПТС / СТС</h3>
            <p class="vnesud-object-card__desc">Паспорт и свидетельство транспортного средства — идентификация объекта экспертизы.</p>
          </div>
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--blue">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Договор / полис</h3>
            <p class="vnesud-object-card__desc">Договор купли-продажи, страховой полис, договор на ремонтные работы.</p>
          </div>
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--purple">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Фото</h3>
            <p class="vnesud-object-card__desc">Фотографии транспортного средства, повреждений, места ДТП, результатов ремонта.</p>
          </div>
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Расчёт страховой</h3>
            <p class="vnesud-object-card__desc">Расчёт стоимости восстановительного ремонта от страховой компании, калькуляция.</p>
          </div>
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--blue">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Протокол СТО</h3>
            <p class="vnesud-object-card__desc">Протокол осмотра или акт выполненных работ от станции технического обслуживания.</p>
          </div>
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--purple">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2V9l-2-2v12h4"/><path d="M14 2h6a2 2 0 0 1 2 2v6"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Акт осмотра</h3>
            <p class="vnesud-object-card__desc">Акт осмотра транспортного средства, акт о повреждениях, акт о некачественном ремонте.</p>
          </div>
        </div>
      </div>
    </section>

    <?php include __DIR__ . '/components/avtotovarovedcheskaya-common/directions.php'; ?>

    <?php include __DIR__ . '/components/avtotovarovedcheskaya-common/etapy.php'; ?>
    <?php include __DIR__ . '/components/avtotovarovedcheskaya-common/faq.php'; ?>

    <?php $faq->addQuestion('Сколько стоит автотовароведческая экспертиза?', 'Стоимость автотовароведческой экспертизы начинается от 12 000 ₽. Цена зависит от вида экспертизы (стоимость ТС, качество ремонта, УТС).'); ?>
    <?php $faq->addQuestion('Можно ли оспорить расчёт страховой?', 'Да, мы проверим расчёт страховой компании, найдём занижения и неточности. Средний прирост выплаты после нашей экспертизы — +180 000 ₽.'); ?>
    <?php $faq->addQuestion('Что такое УТС и как его рассчитать?', 'Утрата товарной стоимости (УТС) — это снижение рыночной стоимости автомобиля после ремонта. Мы рассчитаем УТС на основе методик ЦБ РФ.'); ?>
    <?php $serviceArticles->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО'); ?>
    <?php $serviceArticles->add('blog/kasko-ne-zaplatila-polnuyu-summu/', 'Страховая по КАСКО не заплатила полную сумму'); ?>
    <?php $serviceArticles->add('blog/kak-rasschitat-utsg/', 'Как рассчитать УТСГ'); ?>
        <?php $serviceArticles->render(); ?>

    <?php $geo->renderRemoteSection(); ?>


  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/lib/utils.js" defer></script>
    <script src="/assets/js/modules/burger.js" defer></script>
$1
  <script src="/assets/js/modules/smooth-scroll.js" defer></script>
  <script src="/assets/js/modules/scroll-animations.js" defer></script>
  <script src="/assets/js/modules/path-utils.js" defer></script>

  <script src="/assets/js/main.js" defer></script>
  <script src="/assets/js/modules/motion-injector.js" defer></script>
<!-- Bitrix24 CRM button -->
<script>
  (function(w,d,u){
    var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
    var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
  })(window,document,'https://cdn-ru.bitrix24.ru/b28395472/crm/site_button/loader_1_4bhu01.js');
</script>
</body>
</html>



