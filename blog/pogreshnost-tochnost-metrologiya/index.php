<?php require_once __DIR__ . '/../../article-helper.php'; $article = new ArticleHelper('Погрешность и точность: почему эксперт обязан говорить интервалами', 'Точность результата не превосходит точности оснований: источники неопределённости, метрологические правила измерений, поверка приборов и ФГИС АРШИН. Чек-лист и формулировки замечаний.'); $article->setCategory('Рецензия'); ?>
<?php require_once __DIR__ . '/../../related-articles-helper.php'; $related = new RelatedArticlesHelper(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <meta charset="UTF-8">
  <script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=103560259', 'ym');

    ym(103560259, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
  </script>
  <link rel="canonical" href="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/pogreshnost-tochnost-metrologiya/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Погрешность и точность: почему эксперт обязан говорить интервалами — Объектив-Эксперт</title>
  <meta name="description" content="Точность результата не превосходит точности оснований: источники неопределённости, метрологические правила измерений, поверка приборов и ФГИС АРШИН.">
  <meta property="og:title" content="Погрешность и точность: почему эксперт обязан говорить интервалами">
  <meta property="og:description" content="Точность результата не превосходит точности оснований: источники неопределённости, метрологические правила измерений, поверка приборов и ФГИС АРШИН.">
  <meta property="og:type" content="article">
  <meta property="og:url" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/pogreshnost-tochnost-metrologiya/">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Погрешность и точность: почему эксперт обязан говорить интервалами",
  "description": "Точность результата не превосходит точности оснований: источники неопределённости, метрологические правила измерений, поверка приборов.",
  "datePublished": "2026-12-24",
  "author": { "@type": "Organization", "name": "Объектив-Эксперт" },
  "publisher": { "@type": "Organization", "name": "Объектив-Эксперт", "logo": { "@type": "ImageObject", "url": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/logo.png" } }
}
  </script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Главная", "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/" },
    { "@type": "ListItem", "position": 2, "name": "Блог", "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/" },
    { "@type": "ListItem", "position": 3, "name": "Погрешность и точность", "item": "https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/blog/pogreshnost-tochnost-metrologiya/" }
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
  <?php $related->add('blog/nauchnaya-sostoyatelnost-ekspertnogo-zaklyucheniya/', 'Научная состоятельность экспертного заключения', 'review'); ?>
    <?php $related->add('blog/logika-ekspertnogo-issledovaniya/', 'Логика экспертного исследования', 'review'); ?>
    <?php $related->add('blog/veroyatnostnyy-vyvod/', 'Вероятностный вывод — не дефект заключения', 'review'); ?>
    <?php $article->render(); ?>
</head>
<body>
  <?php include __DIR__ . '/../../components/header.php'; ?>
  <a href="#main-content" class="skip-link">Перейти к содержимому</a>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  <main id="main-content">
    <section class="article-hero">
      <div class="container">
        <div class="article-hero__meta">
          <span class="article-hero__category article-hero__category--review">Рецензия</span>
          <span class="article-hero__date">24.12.2026</span>
        </div>
        <h1 class="article-hero__title">Погрешность и точность: почему эксперт обязан говорить интервалами</h1>
      </div>
    </section>
    <article class="article-content">
      <div class="container">
        <div class="article-toc">
          <h3 class="article-toc__title">Содержание</h3>
          <ul class="article-toc__list">
            <li class="article-toc__item"><a href="#toc-1" class="article-toc__link">1. Точность — свойство не вывода, а данных</a></li>
            <li class="article-toc__item"><a href="#toc-2" class="article-toc__link">2. Откуда берётся неопределённость</a></li>
            <li class="article-toc__item"><a href="#toc-3" class="article-toc__link">3. Урок метрологии: чему учит линейка</a></li>
            <li class="article-toc__item"><a href="#toc-4" class="article-toc__link">4. Поверка: прибор должен быть легальным</a></li>
            <li class="article-toc__item"><a href="#toc-5" class="article-toc__link">5. Чек-лист рецензента</a></li>
            <li class="article-toc__item"><a href="#toc-6" class="article-toc__link">6. Ложная точность</a></li>
            <li class="article-toc__item"><a href="#toc-7" class="article-toc__link">7. Как погрешность транслируется в вывод</a></li>
          </ul>
        </div>
        <h2 id="toc-1">Точность — свойство не вывода, а данных</h2>
        <p>Читатель заключения обычно ждёт числа: скорость — столько-то, расстояние — столько-то. И эксперт, дающий число «без хвоста», выглядит увереннее. Увереннее — но не правильнее. <strong>Точность результата не превосходит точности его оснований</strong>. Если исходные величины взяты с разбросом, измерены с погрешностью или приняты по таблице, то точное число на выходе — не результат исследования, а его маска.</p>
        <h2 id="toc-2">Откуда берётся неопределённость</h2>
        <p>Неопределённость результата складывается из трёх источников:</p>
        <ul>
          <li><strong>Погрешность измерения.</strong> Любое измерение выполнено с точностью инструмента. Корректная запись результата — «37,4 ± 0,5 мм», а не «37,4 мм».</li>
          <li><strong>Разброс исходных данных.</strong> Многие величины принципиально не имеют единственного значения: время реакции человека — диапазон, коэффициент сцепления — зависимость от состояния покрытия.</li>
          <li><strong>Неопределённость модели.</strong> Методика упрощает реальность, и упрощение вносит собственный сдвиг.</li>
        </ul>
        <h2 id="toc-3">Урок метрологии: чему учит линейка</h2>
        <p><strong>Правило первое:</strong> результат измерения — всегда интервал. Корректная запись содержит погрешность.</p>
        <p><strong>Правило второе:</strong> последний знак результата определяется прибором, а не желанием.</p>
        <p><strong>Правило третье:</strong> погрешность округляется вверх, результат — до её разряда.</p>
        <p><strong>Правило четвёртое:</strong> прибор должен быть назван и годен.</p>
        <p><strong>Правило пятое:</strong> косвенные измерения наследуют погрешности всех входов.</p>
        <h2 id="toc-4">Поверка: прибор должен быть легальным</h2>
        <p><strong>Поверка</strong> — это подтверждение соответствия прибора метрологическим требованиям. От калибровки она отличается жёстко: калибровка — добровольная процедура, поверка — процедура с юридическим результатом «пригоден / непригоден».</p>
        <ul>
          <li><strong>прибор — утверждённого типа.</strong> Средство измерений должно быть внесено в реестр утверждённых типов;</li>
          <li><strong>поверка действительна.</strong> Срок действия поверки исчисляется с даты поверки и ограничен межповерочным интервалом;</li>
          <li><strong>поверку проводят только аккредитованные лица.</strong> Результат подтверждается записью в ФГИС «АРШИН»;</li>
          <li><strong>поверка действительна для тех величин и диапазонов</strong>, в которых прибор применён.</li>
        </ul>
        <h2 id="toc-5">Чек-лист рецензента</h2>
        <ul>
          <li>каким прибором, с какой точностью и в каких условиях выполнено измерение?</li>
          <li>прибор утверждённого типа?</li>
          <li>дата поверки и межповерочный интервал накрывают дату исследования; поверка подтверждена в ФГИС «АРШИН»?</li>
          <li>прибор применён в поверенном диапазоне?</li>
          <li>погрешность указана в записи результата?</li>
          <li>если величина косвенная — учтены ли погрешности всех ступеней пересчёта?</li>
        </ul>
        <h2 id="toc-6">Ложная точность</h2>
        <p><strong>Ложная точность</strong> — это выдача результата с большим числом значащих цифр, чем позволяют основания. Классические приметы:</p>
        <ul>
          <li>тормозной путь, вычисленный «37,4 м», при длине следа, измеренной с точностью до полуметра;</li>
          <li>результат «98,7%», где знак после запятой отражает не данные, а арифметику.</li>
        </ul>
        <h2 id="toc-7">Как погрешность транслируется в вывод</h2>
        <p>Результат исследования наследует неопределённость всех входов. Рецензенту достаточно проверить логику наследования:</p>
        <ul>
          <li>если исходная величина взята в диапазоне, соответствующий диапазон должен появиться в результате;</li>
          <li>если накопленная неопределённость перекрывает границу между ответами на вопрос, вывод обязан быть вариантным, а не точечным.</li>
        </ul>
        <div class="article-cta">
          <h3 class="article-cta__title">Нужна помощь?</h3>
          <p class="article-cta__desc">Проверим метрологическую корректность экспертного заключения</p>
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
