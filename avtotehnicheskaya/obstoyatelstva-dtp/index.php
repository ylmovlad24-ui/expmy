<?php require_once __DIR__ . '/../../geoip-helper.php'; $geo = new GeoIPHelper('Обстоятельства ДТП', 'Экспертиза обстоятельств ДТП: скорость, тормозной путь, возможность избежать столкновения. Судебная и внесудебная.'); ?>
<?php require_once __DIR__ . '/../../service-articles-helper.php'; $serviceArticles = new ServiceArticlesHelper(); ?>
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
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/avtotehnicheskaya/obstoyatelstva-dtp/">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
  "description": "Судебная автотехническая экспертиза: обстоятельства ДТП, техническое состояние ТС, следы на ТС и месте ДТП, техническое состояние дороги. 4 вида САТЭ.",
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
</head>
<body>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <?php include __DIR__ . '/../../components/header.php'; ?>
  <?php $geo->renderBanner(); ?>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  

  <main id="main-content">

    <!-- 1. Hero -->
    <section class="vnesud-hero reveal-entrance">
      <div class="container vnesud-hero__inner">
        <div class="vnesud-hero__text">
          <h1 class="vnesud-hero__title"><?php $geo->renderH1(); ?></h1>
          <div class="vnesud-hero-meta">
            <p class="vnesud-hero__badge">Скорость · Тормозной путь · ПДД · Время реакции</p>
            <span class="vnesud-hero-badge-count">11 задач</span>
          </div>

          <!-- Предмет экспертизы -->
          <div class="vnesud-hero-subject">
            <h3 class="vnesud-hero-subject__title">Что установит экспертиза</h3>
            <p class="vnesud-hero-subject__desc">Скорость и тормозной путь, соблюдение ПДД и время реакции, техническое состояние — всё, что определяет виновника ДТП.</p>
            <div class="vnesud-hero-subject-tags">
              <span class="vnesud-hero-subject-tag">Скорость</span>
              <span class="vnesud-hero-subject-tag">Тормозной путь</span>
              <span class="vnesud-hero-subject-tag">Время реакции</span>
              <span class="vnesud-hero-subject-tag">ПДД</span>
              <span class="vnesud-hero-subject-tag">Причинная связь</span>
            </div>
          </div>

          <div class="vnesud-hero__actions">
            <a href="#contact-form" class="btn btn--primary">Получить консультацию</a>
            <a href="#directions" class="vnesud-hero__link">Виды экспертизы ></a>
          </div>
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

    <!-- 2. Объекты -->
    <section class="vnesud-section reveal">
      <div class="container">
        <h2 class="vnesud-section__title">Объекты экспертизы</h2>
        <p class="vnesud-section__subtitle">То, что исследуется при проведении экспертизы</p>

        <div class="vnesud-objects-grid">
          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Материалы дел</h3>
            <p class="vnesud-object-card__desc">Уголовные, административные, гражданские и арбитражные дела — постановления, определения, протоколы</p>
          </div>

          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--blue">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Фото- и видеоизображения</h3>
            <p class="vnesud-object-card__desc">Не требующие правовой оценки — фото места ДТП, ТС, следов, повреждений</p>
          </div>

          <div class="vnesud-object-card">
            <div class="vnesud-object-card__icon-wrap vnesud-object-card__icon-wrap--purple">
              <svg class="vnesud-object-card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 22 25 2 13 9 1 22"/><polygon points="1 12 13 5 25 18 13 25 1 18"/></svg>
            </div>
            <h3 class="vnesud-object-card__title">Схемы и протоколы</h3>
            <p class="vnesud-object-card__desc">Схемы ДТП, протоколы осмотра ТС, объяснения участников и свидетелей</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Задачи -->
    <section class="vnesud-section vnesud-section--alt reveal">
      <div class="container">
        <h2 class="vnesud-section__title">Задачи экспертизы</h2>
        <p class="vnesud-section__subtitle">11 задач, сгруппированных по направлениям</p>

        <div class="vnesud-task-groups">
          <!-- Группа 1: Скорость -->
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Скорость движения</h3>
              <span class="vnesud-task-group__count">3 задачи</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">1</span><span class="task-item__text">Определение скорости движения транспортного средства (далее – ТС) в заданные моменты времени, в частности, перед торможением, в момент наезда на пешехода или столкновения с другим ТС и т. п.</span></li>
              <li class="task-item"><span class="task-item__num">2</span><span class="task-item__text">Определение скорости ТС, соответствующей дальности общей видимости.</span></li>
              <li class="task-item"><span class="task-item__num">3</span><span class="task-item__text">Определение критической по заносу или опрокидыванию скорости при движении на повороте.</span></li>
            </ul>
          </div>

          <!-- Группа 2: Торможение -->
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--blue">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="4"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Торможение и расстояние</h3>
              <span class="vnesud-task-group__count">3 задачи</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">4</span><span class="task-item__text">Определение места расположения ТС в заданные моменты времени (в частности, удаление ТС от места наезда или столкновения в момент возникновения опасности для движения).</span></li>
              <li class="task-item"><span class="task-item__num">5</span><span class="task-item__text">Определение тормозного, остановочного путей, расстояния, преодолеваемого ТС в заданные промежутки времени.</span></li>
              <li class="task-item"><span class="task-item__num">6</span><span class="task-item__text">Определение тормозного, остановочного времени, а также времени, затраченного ТС на преодоление определенных участков пути.</span></li>
            </ul>
          </div>

          <!-- Группа 3: ПДД -->
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--purple">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">ПДД и время реакции</h3>
              <span class="vnesud-task-group__count">3 задачи</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">7</span><span class="task-item__text">Установление момента возникновения опасности для движения в условиях ограниченной видимости или обзорности.</span></li>
              <li class="task-item"><span class="task-item__num">8</span><span class="task-item__text">Определение требований Правил дорожного движения Российской Федерации (далее – ПДД РФ), которыми в данной дорожно-транспортной ситуации (далее – ДТС) должны были руководствоваться участники дорожного движения.</span></li>
              <li class="task-item"><span class="task-item__num">9</span><span class="task-item__text">Определение, соответствовали ли действия участников дорожного движения требованиям ПДД РФ, которыми в данной ДТС они должны были руководствоваться.</span></li>
            </ul>
          </div>

          <!-- Группа 4: Причинность -->
          <div class="vnesud-task-group">
            <div class="vnesud-task-group__header">
              <div class="vnesud-task-group__icon-wrap vnesud-task-group__icon-wrap--red">
                <svg class="vnesud-task-group__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              </div>
              <h3 class="vnesud-task-group__title">Причинно-следственная связь</h3>
              <span class="vnesud-task-group__count">2 задачи</span>
            </div>
            <ul class="vnesud-task-group__list">
              <li class="task-item"><span class="task-item__num">10</span><span class="task-item__text">Установление наличия (отсутствия) у водителя ТС технической возможности предотвратить ДТП путем торможения в момент возникновения опасности или иной момент развития ДТС, определенный органом, назначившим экспертизу.</span></li>
              <li class="task-item"><span class="task-item__num">11</span><span class="task-item__text">Определение причинной связи между несоответствиями действий участников дорожного движения требованиям ПДД РФ, которыми в данной ДТС они должны были руководствоваться, и фактом ДТП.</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <?php $exclude_slug = 'obstoyatelstva-dtp'; include '../components/avtotech-common/kak-issleduetsya.php'; ?>
    <?php include '../components/avtotech-common/ishodnye-dannie.php'; ?>
    <?php include '../components/avtotech-common/directions.php'; ?>
    <?php include '../components/avtotech-common/etapy.php'; ?>
    <?php include '../components/avtotech-common/faq.php'; ?>

    <?php $serviceArticles->add('blog/dtp-ne-vinovat-vmensyayut/', 'В ДТП виноваты не вы — но вменяют'); ?>
    <?php $serviceArticles->add('blog/ne-uspel-zatormozhit/', 'Не успел затормозить — как доказать что не виноват'); ?>
    <?php $serviceArticles->add('blog/vosstanovit-dtp-po-zapyasyam/', 'Как восстановить картину ДТП по видеорегистратору'); ?>
        <?php $serviceArticles->render(); ?>

    <?php $geo->renderRemoteSection(); ?>

  </main>

  <?php include __DIR__ . '/../../components/footer.php'; ?>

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



