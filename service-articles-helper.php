<?php
/**
 * Helper для добавления блока "Полезные статьи" на страницы услуг
 * 
 * Использование:
 * require_once __DIR__ . '/service-articles-helper.php';
 * $articles = new ServiceArticlesHelper();
 * $articles->add('blog/kak-poluchit-vyplatu-po-osago/', 'Страховая занизила выплату по ОСАГО');
 * $articles->render();
 */

class ServiceArticlesHelper
{
    private $articles = [];
    private $baseUrl = 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf';

    public function add(string $slug, string $title)
    {
        $this->articles[] = [
            'slug' => $slug,
            'title' => $title,
        ];
        return $this;
    }

    public function render()
    {
        if (empty($this->articles)) {
            return;
        }

        echo '      <!-- Полезные статьи -->' . "\n";
        echo '      <div class="service-articles">' . "\n";
        echo '        <h3 class="service-articles__title">Полезные статьи</h3>' . "\n";
        echo '        <ul class="service-articles__list">' . "\n";

        $i = 1;
        foreach ($this->articles as $article) {
            echo '          <li class="service-articles__item">' . "\n";
            echo '            <a href="' . $article['slug'] . '" class="service-articles__link">' . "\n";
            echo '              <span class="service-articles__link-icon">→</span>' . "\n";
            echo '              <span>' . $article['title'] . '</span>' . "\n";
            echo '            </a>' . "\n";
            echo '          </li>' . "\n";
            $i++;
        }

        echo '        </ul>' . "\n";
        echo '      </div>' . "\n";
    }
}
