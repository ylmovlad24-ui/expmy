<?php
/**
 * Helper для интеграции GeoIP в сервисные страницы
 * Включает: определение города, SEO-данные, GeoIP-баннер, блок удалённой экспертизы
 * 
 * Использование:
 * require_once __DIR__ . '/../geoip-helper.php';
 * $helper = new GeoIPHelper('Автотехническая экспертиза', 'Судебная автотехническая экспертиза...');
 * $helper->renderHead(); // в <head>
 * $helper->renderBanner(); // перед <main>
 * $helper->renderRemoteSection(); // внутри <main>
 */

// Подключаем BreadcrumbHelper
if (!class_exists('BreadcrumbHelper')) {
    require_once __DIR__ . '/breadcrumb-helper.php';
}

class GeoIPHelper
{
    private $pageTitle;
    private $pageDescription;
    private $pageOgTitle;
    private $pageCanonical;
    private $city;
    private $isBarnaul;
    private $isRemote;

    public function __construct(string $pageTitle, string $pageDescription, string $pageOgTitle = null)
    {
        $this->pageTitle = $pageTitle;
        $this->pageDescription = $pageDescription;
        $this->pageOgTitle = $pageOgTitle ?? $pageTitle;
        $this->pageCanonical = 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf' . $_SERVER['REQUEST_URI'] ?? '/';
        
        // Определяем город
        if (!class_exists('GeoIPDetector')) {
            require_once __DIR__ . '/geoip.php';
        }
        
        $this->city = GeoIPDetector::detectCity();
        $this->isBarnaul = GeoIPDetector::isBarnaul($this->city);
        $this->isRemote = GeoIPDetector::isRemote($this->city);
        
        // Обновляем SEO-данные
        $this->updateSeoData();
    }

    private function updateSeoData()
    {
        if ($this->city && $this->city !== 'altay') {
            $this->pageTitle = "{$this->pageTitle} в {$this->city}";
            $this->pageDescription = "{$this->pageDescription}. Доступно удалённое заключение для жителей {$this->city}.";
            $this->pageOgTitle = "{$this->pageOgTitle} в {$this->city}";
        } elseif ($this->city === 'altay') {
            $this->pageTitle = "{$this->pageTitle} в Алтайском крае";
            $this->pageDescription = "{$this->pageDescription}. Удалённое заключение эксперта для всех городов Алтайского края.";
            $this->pageOgTitle = "{$this->pageOgTitle} в Алтайском крае";
        }
    }

    /**
     * Выводит SEO-теги в <head>
     */
    public function renderHead()
    {
        ?>
  <link rel="canonical" href="<?php echo $this->pageCanonical; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $this->pageTitle; ?> — Объектив-Эксперт</title>
  <meta name="description" content="<?php echo $this->pageDescription; ?>">
  <meta property="og:title" content="<?php echo $this->pageOgTitle; ?>">
  <meta property="og:description" content="<?php echo $this->pageDescription; ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo $this->pageCanonical; ?>">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/og-image-1200x630.jpg">
  <link rel="stylesheet" href="/assets/css/components/geoip.css?v=1">
  <link rel="stylesheet" href="/assets/css/pages/remote-expertise.css?v=1">
  
  <!-- BreadcrumbList Schema.org -->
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
      "name": "<?php echo $this->pageTitle; ?>",
      "item": "<?php echo $this->pageCanonical; ?>"
    }
  ]
}
  </script>
  
  <!-- Service Schema.org -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "<?php echo $this->pageTitle; ?>",
  "provider": {
    "@type": "Organization",
    "name": "Объектив-Эксперт",
    "telephone": "+79059830969",
    "email": "896675@bk.ru"
  },
  "areaServed": {
    "@type": "City",
    "name": "Барнаул"
  },
  "description": "<?php echo $this->pageDescription; ?>",
  "offers": {
    "@type": "Offer",
    "price": "15000",
    "priceCurrency": "RUB",
    "availability": "https://schema.org/InStock"
  }
}
  </script>
        <?php
    }

    /**
     * Выводит GeoIP-баннер
     */
    public function renderBanner()
    {
        if (!$this->city || $this->isBarnaul) {
            return;
        }

        $banner = GeoIPDetector::getCityBanner($this->city);
        if ($banner) {
            ?>
  <div class="container">
    <?php echo $banner; ?>
  </div>
            <?php
        }
    }

    /**
     * Выводит блок "Удалённое заключение" (только для городов ≠ Барнаул)
     */
    public function renderRemoteSection()
    {
        if (!$this->isRemote) {
            return;
        }

        $ctaText = $this->getCTAText();
        $ctaLink = $this->getCTALink();
        $linkText = $this->getLinkText();
        ?>
  <section id="remote-info" class="vnesud-section reveal">
    <div class="container">
      <h2 class="vnesud-section__title">Удалённое заключение эксперта для жителей <?php echo $this->city; ?></h2>
      <p class="vnesud-section__subtitle">Не нужно ехать в Барнаул! Получите профессиональную экспертизу, не выходя из дома</p>
      
      <div class="remote-expertise-grid">
        <div class="remote-card">
          <div class="remote-card__icon">📄</div>
          <h3 class="remote-card__title">Отправьте документы онлайн</h3>
          <p class="remote-card__desc">Сфотографируйте или отправьте сканы документов, протоколов ДТП, фотографий повреждений через мессенджер или email</p>
        </div>
        <div class="remote-card">
          <div class="remote-card__icon">📹</div>
          <h3 class="remote-card__title">Онлайн-консультация</h3>
          <p class="remote-card__desc">Проведём видеоконсультацию по WhatsApp или Zoom. Обсудим детали, ответим на вопросы, уточним детали дела</p>
        </div>
        <div class="remote-card">
          <div class="remote-card__icon">⚖️</div>
          <h3 class="remote-card__title">Заключение по почте</h3>
          <p class="remote-card__desc">Получите официальное заключение эксперта в электронном виде (с ЭЦП) или заказным письмом с доставкой на дом</p>
        </div>
        <div class="remote-card remote-card--highlight">
          <div class="remote-card__icon">🏛️</div>
          <h3 class="remote-card__title">Принимается судами</h3>
          <p class="remote-card__desc">Заключение эксперта имеет полную юридическую силу и принимается судами всех инстанций на территории РФ</p>
        </div>
      </div>

      <div class="remote-cta">
        <a href="<?php echo $ctaLink; ?>" class="btn btn--primary"><?php echo $ctaText; ?></a>
        <p class="remote-cta__note">Работаем со всеми городами Алтайского края: Бийск, Новоалтайск, Рубцовск, Камень-на-Оби, Заринск, Волчиха, Славгород</p>
      </div>
    </div>
  </section>
        <?php
    }

    /**
     * Обновляет H1 в hero-секции
     */
    public function renderH1()
    {
        if ($this->isBarnaul || $this->city === null) {
            echo $this->pageTitle;
        } elseif ($this->isRemote) {
            echo "{$this->pageTitle} в {$this->city}";
        } elseif ($this->city === 'altay') {
            echo "{$this->pageTitle} в Алтайском крае";
        }
    }

    /**
     * Обновляет badge в hero-секции
     */
    public function renderBadge(string $defaultBadge)
    {
        if ($this->isRemote) {
            echo "Судебная экспертиза + удалённое заключение. Не нужно ехать в Барнаул!";
        } elseif ($this->city === 'altay') {
            echo "Судебная экспертиза для жителей Алтайского края. Удалённое заключение эксперта.";
        } else {
            echo $defaultBadge;
        }
    }

    /**
     * Обновляет CTA-ссылки в hero-секции
     */
    public function renderCTA(string $defaultCTALink, string $defaultCTAText, string $defaultLinkText)
    {
        $ctaLink = $this->isRemote ? 'kontakty/' : $defaultCTALink;
        $linkText = $this->isRemote ? 'Как работает удалённое заключение >' : $defaultLinkText;
        ?>
          <div class="vnesud-hero__actions">
            <a href="<?php echo $ctaLink; ?>" class="btn btn--primary"><?php echo $defaultCTAText; ?></a>
            <a href="<?php echo $this->isRemote ? '#remote-info' : ltrim($defaultCTALink, '/'); ?>" class="vnesud-hero__link"><?php echo $linkText; ?></a>
          </div>
        <?php
    }

    private function getCTAText(): string
    {
        return 'Заказать удалённую экспертизу';
    }

    private function getCTALink(): string
    {
        return 'kontakty/';
    }

    private function getLinkText(): string
    {
        return 'Как работает удалённое заключение >';
    }

    /**
     * Выводит BreadcrumbList JSON-LD
     * @param array $breadcrumbs Массив ['Название' => 'URL', ...]
     */
    public function renderBreadcrumb(array $breadcrumbs)
    {
        $breadcrumb = new BreadcrumbHelper();
        foreach ($breadcrumbs as $name => $url) {
            $breadcrumb->add($name, is_string($url) ? $url : null);
        }
        $breadcrumb->render();
    }
}
