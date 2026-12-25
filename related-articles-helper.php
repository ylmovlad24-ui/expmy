<?php
/**
 * Helper для добавления блока "Смотрите также" в статьи блога
 * 
 * Использование:
 * require_once __DIR__ . '/related-articles-helper.php';
 * $related = new RelatedArticlesHelper();
 * $related->add('blog/kak-proverit-mashinu-pered-pokupkoy/', 'Как проверить машину перед покупкой — чек-лист', 'auto');
 * $related->add('blog/strahovaya-otkazala-v-vyplate/', 'Страховая отказала в выплате — что делать', 'auto');
 * $related->render();
 */

class RelatedArticlesHelper
{
    private $articles = [];
    private $baseUrl = 'https://xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf';

    public function add(string $slug, string $title, string $category = 'auto')
    {
        $this->articles[] = [
            'slug' => $slug,
            'title' => $title,
            'category' => $category,
        ];
        return $this;
    }

    public function render()
    {
        if (empty($this->articles)) {
            return;
        }

        echo '      <!-- Related Articles -->' . "\n";
        echo '      <div class="related-articles">' . "\n";
        echo '        <h3 class="related-articles__title">Смотрите также</h3>' . "\n";
        echo '        <div class="related-articles__grid">' . "\n";

        foreach ($this->articles as $article) {
            $catClass = 'related-articles__card--' . $article['category'];
            $catLabel = $article['category'] === 'auto' ? 'Авто' : 
                       ($article['category'] === 'tovar' ? 'Товары' : 'Рецензия');
            
            echo '          <a href="' . $article['slug'] . '" class="related-articles__card ' . $catClass . '">' . "\n";
            echo '            <span class="related-articles__category">' . $catLabel . '</span>' . "\n";
            echo '            <h4 class="related-articles__card-title">' . $article['title'] . '</h4>' . "\n";
            echo '          </a>' . "\n";
        }

        echo '        </div>' . "\n";
        echo '      </div>' . "\n";
    }
}
