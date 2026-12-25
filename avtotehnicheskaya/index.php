<?php
require_once __DIR__ . '/../geoip-helper.php';
$geo = new GeoIPHelper('Автотехническая экспертиза', 'Судебная автотехническая экспертиза: обстоятельства ДТП, техническое состояние ТС, трасология. Судебная и внесудебная. Эксперты в реестре Минюста.');
?>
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
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/avtotehnicheskaya/">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">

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
  "name": "Автотехническая экспертиза — Независимая экспертиза",
  "description": "Судебная автотехническая экспертиза: обстоятельства ДТП, техническое состояние ТС, следы на ТС и месте ДТП, криминалистическая экспертиза видео- и звукозаписей. 4 вида САТЭ",
  "telephone": "+79059830969",
  "email": "896675@bk.ru",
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
  <?php include __DIR__ . '/../components/header.php'; ?>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  
  <?php $geo->renderBanner(); ?>

  <main id="main-content">

    <!-- 1. Hero (нулевой блок) -->
    <section class="vnesud-hero reveal-entrance">
      <div class="container vnesud-hero__inner">
        <div class="vnesud-hero__text">
          <h1 class="vnesud-hero__title"><?php $geo->renderH1(); ?></h1>
          <p class="vnesud-hero__badge"><?php $geo->renderBadge('Судебная экспертиза обстоятельств ДТП, технического состояния ТС, следов на ТС и месте ДТП, технического состояния дороги'); ?></p>
          <?php $geo->renderCTA('#directions', 'Получить консультацию', 'Виды экспертизы >'); ?>
        </div>

        <!-- Принципы работы — карточки в hero -->
        <div class="vnesud-hero-principles">
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <h3 class="vnesud-hero-principle__title">Объективность</h3>
            <p class="vnesud-hero-principle__desc">Не представляем ни одну из сторон — заключение основано на фактах и методиках, а не на чьих-либо интересах</p>
          </div>
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            <h3 class="vnesud-hero-principle__title">Всесторонность</h3>
            <p class="vnesud-hero-principle__desc">Анализируем все аспекты: скорость, тормозной путь, состояние ТС, дорожные условия, действия обоих водителей</p>
          </div>
          <div class="vnesud-hero-principle">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <h3 class="vnesud-hero-principle__title">Полнота</h3>
            <p class="vnesud-hero-principle__desc">Фиксируем всё: осмотры, эксперименты, расчёты, фототаблицы — чтобы ни у кого не осталось вопросов</p>
          </div>
          <div class="vnesud-hero-principle vnesud-hero-principle--highlight">
            <svg class="vnesud-hero-principle__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <h3 class="vnesud-hero-principle__title">Эксперты в реестре Минюста</h3>
            <p class="vnesud-hero-principle__desc">Наши эксперты включены в ЕГР — это гарантирует право на проведение судебных экспертиз</p>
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
        <p class="vnesud-section__subtitle">Экспертиза решает широкий круг задач — от установления скорости до определения причинной связи между неисправностью и ДТП</p>
        <div class="vnesud-task-groups">
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Обстоятельства ДТП</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">1</span><span class="task-item__text">С какой скоростью двигалось ТС в момент возникновения опасности?</span></li>
              <li class="task-item"><span class="task-item__num">2</span><span class="task-item__text">Была ли техническая возможность предотвратить ДТП?</span></li>
              <li class="task-item"><span class="task-item__num">3</span><span class="task-item__text">Соответствовали ли действия водителя ПДД?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--blue">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Техническое состояние</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">4</span><span class="task-item__text">Было ли ТС исправно до момента ДТП?</span></li>
              <li class="task-item"><span class="task-item__num">5</span><span class="task-item__text">Когда возникла неисправность — до или после столкновения?</span></li>
              <li class="task-item"><span class="task-item__num">6</span><span class="task-item__text">Есть ли причинная связь между неисправностью и ДТП?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--purple">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Следы и механизм</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">7</span><span class="task-item__text">Как происходило столкновение — угол, место, характер контакта?</span></li>
              <li class="task-item"><span class="task-item__num">8</span><span class="task-item__text">Каковы траектории движения до и после столкновения?</span></li>
              <li class="task-item"><span class="task-item__num">9</span><span class="task-item__text">Какие следы оставлены на ТС и месте ДТП?</span></li>
            </ul>
          </div>
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--red">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Дорожные условия</h3>
              <span class="vnesud-task-group__count">3 вопроса</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">10</span><span class="task-item__text">Соответствовало ли дорожное покрытие условиям движения?</span></li>
              <li class="task-item"><span class="task-item__num">11</span><span class="task-item__text">Влияли ли дорожные условия на развитие ДТП?</span></li>
              <li class="task-item"><span class="task-item__num">12</span><span class="task-item__text">Были ли соблюдены условия видимости и обзорности?</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <?php include __DIR__ . '/components/avtotech-common/kak-issleduetsya.php'; ?>

    <?php include __DIR__ . '/components/avtotech-common/ishodnye-dannie.php'; ?>

    <?php include __DIR__ . '/components/avtotech-common/directions.php'; ?>

    <?php include __DIR__ . '/components/avtotech-common/etapy.php'; ?>
    <?php include __DIR__ . '/components/avtotech-common/faq.php'; ?>

    <?php $faq->addQuestion('Сколько стоит автотехническая экспертиза?', 'Стоимость автотехнической экспертизы начинается от 15 000 ₽. Точная цена зависит от вида экспертизы (обстоятельства ДТП, техническое состояние, трасология) и сложности дела.'); ?>
    <?php $faq->addQuestion('Сколько дней делается экспертиза?', 'Срок проведения экспертизы — 3-5 рабочих дней. В сложных случаях, требующих дополнительных исследований, срок может быть увеличен.'); ?>
    <?php $faq->addQuestion('Можно ли провести экспертизу удалённо?', 'Да, для жителей всех городов Алтайского края (Бийск, Рубцовск, Новоалтайск и др.) доступно удалённое заключение эксперта. Отправьте документы онлайн, проведите консультацию по видеосвязи.'); ?>
    <?php $faq->addQuestion('Принимается ли заключение в суде?', 'Да, наши заключения принимаются всеми судами РФ. Эксперты включены в реестр Минюста и имеют право проводить судебные экспертизы.'); ?>
    <?php $serviceArticles->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО'); ?>
    <?php $serviceArticles->add('blog/ekspertiza-skorosti-pri-dtp/', 'Экспертиза скорости автомобиля при ДТП'); ?>
    <?php $serviceArticles->add('blog/vozmozhnost-izbezhat-dtp/', 'Была ли возможность избежать ДТП'); ?>
        <?php $serviceArticles->render(); ?>

    <?php $geo->renderRemoteSection(); ?>

  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/lib/utils.js" defer></script>
    <script src="/assets/js/modules/burger.js" defer></script>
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



