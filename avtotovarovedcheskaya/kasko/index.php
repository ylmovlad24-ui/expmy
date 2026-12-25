<?php require_once __DIR__ . '/../../geoip-helper.php'; $geo = new GeoIPHelper('Автотовароведческая в рамках КАСКО', 'Экспертиза в рамках КАСКО: проверка расчёта страховой, занижение.'); ?>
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

  <link rel="canonical" href="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/avtotovarovedcheskaya/kasko/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Экспертиза по КАСКО в Барнауле — проверка выплаты страховой</title>
  <meta name="description" content="Экспертиза по КАСКО в Барнауле: определение ущерба, стоимости ремонта, УТС. Помогаем получить полную выплату.">
  <meta property="og:title" content="Экспертиза по КАСКО в Барнауле — проверка выплаты страховой">
  <meta property="og:description" content="Экспертиза по КАСКО в Барнауле: определение ущерба, стоимости ремонта, УТС. Помогаем получить полную выплату.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/avtotovarovedcheskaya/kasko/">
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
  <link rel="stylesheet" href="/assets/css/main.css?v=8">
  <link rel="stylesheet" href="/assets/css/motion.css?v=8">
  <link rel="stylesheet" href="/assets/css/pages/vnesudebnaya.css?v=111110">
  <link rel="stylesheet" href="/assets/css/pages/avtotech-common.css?v=1">
  <link rel="stylesheet" href="/assets/css/components/service-articles.css?v=1">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": "Автотовароведческая экспертиза КАСКО — Независимая экспертиза",
  "description": "Автотовароведческая экспертиза в рамках КАСКО: стоимость ремонта, УТС, страховое возмещение.",
  "telephone": "+79059830969",
  "email": "896675@bk.ru",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "пер. Прудской, д. 69а, оф. 67",
    "postalCode": "656049",
    "addressLocality": "Барнаул",
    "addressCountry": "RU"
  }
}
  </script>
</head>
<body>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <?php include __DIR__ . '/../../components/header.php'; ?>
  <main id="main-content">

    <!-- 1. Hero -->
    <section class="vnesud-hero">
      <div class="container vnesud-hero__inner">
        <div class="vnesud-hero__text">
          <h1 class="vnesud-hero__title"><?php $geo->renderH1(); ?></h1>
          <p class="vnesud-hero__subtitle">Определяем реальный ущерб, стоимость ремонта и УТС по полису КАСКО</p>
        </div>
        <div class="vnesud-hero__actions">
          <a href="/kontakty/" class="btn btn--primary">Получить консультацию</a>
          <a href="tel:+79059830969" class="btn btn--outline">+7 (905) 983-09-69</a>
        </div>
      </div>
    </section>

    <!-- 2. Что проверяем -->
    <section class="vnesud-section reveal">
      <div class="container">
        <h2 class="vnesud-section__title">Что проверяем по КАСКО</h2>
        <div class="vnesud-check-grid">
          <div class="vnesud-check-item">
            <div class="vnesud-check-item__icon">🔍</div>
            <h3>Обстоятельства ДТП</h3>
            <p>Устанавливаем механизм столкновения, направление удара, скорость движения</p>
          </div>
          <div class="vnesud-check-item">
            <div class="vnesud-check-item__icon">🔧</div>
            <h3>Характер повреждений</h3>
            <p>Определяем: ДТП, износ, производственный брак, некачественный ремонт</p>
          </div>
          <div class="vnesud-check-item">
            <div class="vnesud-check-item__icon">💰</div>
            <h3>Стоимость ремонта</h3>
            <p>Считаем по рыночным ценам, не по тарифам страховой</p>
          </div>
          <div class="vnesud-check-item">
            <div class="vnesud-check-item__icon">📊</div>
            <h3>Утрата товарной стоимости</h3>
            <p>Определяем УТС для новых автомобилей до 5 лет</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Как исследуется -->
    <?php $exclude_slug = 'kasko'; include '../components/avtotovarovedcheskaya-common/kak-issleduetsya.php'; ?>

    <?php include '../components/avtotovarovedcheskaya-common/ishodnye-danniye.php'; ?>

    <?php include '../components/avtotovarovedcheskaya-common/directions.php'; ?>

    <?php include '../components/avtotovarovedcheskaya-common/etapy.php'; ?>

    <!-- 4. FAQ -->
    <?php include '../components/avtotovarovedcheskaya-common/faq.php'; ?>
    <?php $serviceArticles->add('blog/kasko-ne-zaplatila-polnuyu-summu/', 'Страховая по КАСКО не заплатила полную сумму'); ?>
    <?php $serviceArticles->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО'); ?>
    <?php $serviceArticles->add('blog/raschet-ushcherba-posle-dtp/', 'Расчёт ущерба после ДТП'); ?>
        <?php $serviceArticles->render(); ?>

    <?php $geo->renderRemoteSection(); ?>


  </main>
  <?php include __DIR__ . '/../../components/footer.php'; ?>

  <script src="/assets/js/lib/utils.js" defer></script>
  <script src="/assets/js/modules/smooth-scroll.js" defer></script>
  <script src="/assets/js/main.js" defer></script>
  <script src="/assets/js/modules/scroll-animations.js" defer></script>
  <script src="/assets/js/modules/path-utils.js" defer></script>


  <!-- === МОУШН-ДИЗАЙН 2026 === -->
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
