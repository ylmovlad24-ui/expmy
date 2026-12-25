<?php
/**
 * Helper для добавления Article Schema.org на страницы блога
 * 
 * Использование:
 * require_once __DIR__ . '/article-helper.php';
 * $article = new ArticleHelper('Страховая занизила выплату по ОСАГО', 'Проверим расчёт страховой...');
 * $article->setDate('2026-12-24');
 * $article->setCategory('Авто');
 * $article->render();
 */

class ArticleHelper
{
    private $headline;
    private $description;
    private $datePublished;
    private $dateModified;
    private $category;
    private $url;

    public function __construct(string $headline, string $description)
    {
        $this->headline = $headline;
        $this->description = $description;
        $this->datePublished = date('Y-m-d');
        $this->dateModified = date('Y-m-d');
        $this->category = '';
        $this->url = 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf' . $_SERVER['REQUEST_URI'];
    }

    public function setDate(string $date)
    {
        $this->datePublished = $date;
        $this->dateModified = $date;
        return $this;
    }

    public function setCategory(string $category)
    {
        $this->category = $category;
        return $this;
    }

    public function render()
    {
        $article = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $this->headline,
            'description' => $this->description,
            'datePublished' => $this->datePublished,
            'dateModified' => $this->dateModified,
            'author' => [
                '@type' => 'Organization',
                'name' => 'Объектив-Эксперт',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Объектив-Эксперт',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf/assets/logo.png',
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $this->url,
            ],
        ];

        if ($this->category) {
            $article['articleSection'] = $this->category;
        }

        echo '  <script type="application/ld+json">' . "\n";
        echo json_encode($article, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "\n  </script>\n";
    }
}
