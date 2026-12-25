<?php
/**
 * Helper для добавления BreadcrumbList Schema.org
 * Используется на всех сервисных страницах
 * 
 * Использование:
 * require_once __DIR__ . '/../geoip-helper.php';
 * $breadcrumb = new BreadcrumbHelper();
 * $breadcrumb->add('Главная', '/');
 * $breadcrumb->add('Автотехническая экспертиза', '/avtotehnicheskaya/');
 * $breadcrumb->add('Обстоятельства ДТП'); // последняя страница без ссылки
 * $breadcrumb->render(); // вывод JSON-LD в <head>
 */

class BreadcrumbHelper
{
    private $items = [];
    private $baseUrl = 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf';

    public function add(string $name, ?string $url = null)
    {
        $this->items[] = [
            'name' => $name,
            'url' => $url,
        ];
    }

    public function render()
    {
        if (empty($this->items)) {
            return;
        }

        $listItems = [];
        foreach ($this->items as $position => $item) {
            $listItem = [
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => $item['name'],
            ];
            if ($item['url']) {
                $listItem['item'] = $this->baseUrl . ltrim($item['url'], '/');
            }
            $listItems[] = $listItem;
        }

        echo '  <script type="application/ld+json">' . "\n";
        echo json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "\n  </script>\n";
    }
}
