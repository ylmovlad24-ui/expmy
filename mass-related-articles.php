<?php
/**
 * Массовая интеграция блока "Смотрите также" во все статьи блога
 */

$relatedData = [
    'blog/kak-poluchit-vyplatu-po-osago/index.php' => [
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму', 'cat' => 'auto'],
        ['slug' => 'blog/strahovaya-otkazala-v-vyplate/', 'title' => 'Страховая отказала в выплате — что делать', 'cat' => 'auto'],
        ['slug' => 'blog/raschet-ushcherba-posle-dtp/', 'title' => 'Расчёт ущерба после ДТП — как проверить', 'cat' => 'auto'],
    ],
    'blog/dtp-ne-vinovat-vmensyayut/index.php' => [
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/vozmozhnost-izbezhat-dtp/', 'title' => 'Была ли возможность избежать ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/ne-uspel-zatormozhit/', 'title' => 'Не успел затормозить — как доказать что не виноват', 'cat' => 'auto'],
    ],
    'blog/strahovaya-otkazala-v-vyplate/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО', 'cat' => 'auto'],
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму', 'cat' => 'auto'],
        ['slug' => 'blog/osporit-chuzhuyu-ekspertizu/', 'title' => 'Как оспорить чужую экспертизу в суде', 'cat' => 'review'],
    ],
    'blog/kak-proverit-mashinu-pered-pokupkoy/index.php' => [
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар — как вернуть деньги', 'cat' => 'tovar'],
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день', 'cat' => 'tovar'],
        ['slug' => 'blog/magazin-ne-primayet-vozvrat/', 'title' => 'Магазин не принимает возврат товара', 'cat' => 'tovar'],
    ],
    'blog/vozmozhnost-izbezhat-dtp/index.php' => [
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/ne-uspel-zatormozhit/', 'title' => 'Не успел затормозить — как доказать что не виноват', 'cat' => 'auto'],
        ['slug' => 'blog/dtp-ne-vinovat-vmensyayut/', 'title' => 'В ДТП виноваты не вы — но вменяют', 'cat' => 'auto'],
    ],
    'blog/ekspertiza-skorosti-pri-dtp/index.php' => [
        ['slug' => 'blog/vozmozhnost-izbezhat-dtp/', 'title' => 'Была ли возможность избежать ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/dtp-ne-vinovat-vmensyayut/', 'title' => 'В ДТП виноваты не вы — но вменяют', 'cat' => 'auto'],
        ['slug' => 'blog/vosstanovit-dtp-po-zapyasyam/', 'title' => 'Как восстановить картину ДТП по видеорегистратору', 'cat' => 'auto'],
    ],
    'blog/kasko-ne-zaplatila-polnuyu-summu/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО', 'cat' => 'auto'],
        ['slug' => 'blog/strahovaya-otkazala-v-vyplate/', 'title' => 'Страховая отказала в выплате', 'cat' => 'auto'],
        ['slug' => 'blog/raschet-ushcherba-posle-dtp/', 'title' => 'Расчёт ущерба после ДТП', 'cat' => 'auto'],
    ],
    'blog/ekspertiza-nekachestvennogo-remonta/index.php' => [
        ['slug' => 'blog/proverka-kachestva-remonta/', 'title' => 'Как проверить качество ремонта после ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/spor-s-avtoservisom/', 'title' => 'Спор с автосервисом за некачественный ремонт', 'cat' => 'auto'],
        ['slug' => 'blog/osago-repair/', 'title' => 'Экспертиза после ремонта по ОСАГО', 'cat' => 'auto'],
    ],
    'blog/proverka-kachestva-remonta/index.php' => [
        ['slug' => 'blog/ekspertiza-nekachestvennogo-remonta/', 'title' => 'Экспертиза после некачественного ремонта', 'cat' => 'auto'],
        ['slug' => 'blog/spor-s-avtoservisom/', 'title' => 'Спор с автосервисом за некачественный ремонт', 'cat' => 'auto'],
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП', 'cat' => 'auto'],
    ],
    'blog/spor-s-avtoservisom/index.php' => [
        ['slug' => 'blog/ekspertiza-nekachestvennogo-remonta/', 'title' => 'Экспертиза после некачественного ремонта', 'cat' => 'auto'],
        ['slug' => 'blog/proverka-kachestva-remonta/', 'title' => 'Как проверить качество ремонта после ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/posle-remonta-sto/', 'title' => 'Экспертиза после ремонта в СТО', 'cat' => 'auto'],
    ],
    'blog/ne-uspel-zatormozhit/index.php' => [
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/vozmozhnost-izbezhat-dtp/', 'title' => 'Была ли возможность избежать ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/dtp-ne-vinovat-vmensyayut/', 'title' => 'В ДТП виноваты не вы — но вменяют', 'cat' => 'auto'],
    ],
    'blog/vosstanovit-dtp-po-zapyasyam/index.php' => [
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/vozmozhnost-izbezhat-dtp/', 'title' => 'Была ли возможность избежать ДТП', 'cat' => 'auto'],
        ['slug' => 'blog/dtp-ne-vinovat-vmensyayut/', 'title' => 'В ДТП виноваты не вы — но вменяют', 'cat' => 'auto'],
    ],
    'blog/magazin-ne-primayet-vozvrat/index.php' => [
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар — как вернуть деньги', 'cat' => 'tovar'],
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день', 'cat' => 'tovar'],
        ['slug' => 'blog/nayti-eksperta-dlya-proverki/', 'title' => 'Как найти эксперта для проверки чужого заключения', 'cat' => 'review'],
    ],
    'blog/prodali-nekachestvennyy-tovar/index.php' => [
        ['slug' => 'blog/magazin-ne-primayet-vozvrat/', 'title' => 'Магазин не принимает возврат товара', 'cat' => 'tovar'],
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день', 'cat' => 'tovar'],
        ['slug' => 'blog/kak-proverit-mashinu-pered-pokupkoy/', 'title' => 'Как проверить машину перед покупкой', 'cat' => 'auto'],
    ],
    'blog/oborudovanie-slamalos-v-pervyy-den/index.php' => [
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар — как вернуть деньги', 'cat' => 'tovar'],
        ['slug' => 'blog/magazin-ne-primayet-vozvrat/', 'title' => 'Магазин не принимает возврат товара', 'cat' => 'tovar'],
        ['slug' => 'blog/proverka-kachestva-remonta/', 'title' => 'Как проверить качество ремонта после ДТП', 'cat' => 'auto'],
    ],
    'blog/ekspertiza-opponenta/index.php' => [
        ['slug' => 'blog/osporit-chuzhuyu-ekspertizu/', 'title' => 'Как оспорить чужую экспертизу в суде', 'cat' => 'review'],
        ['slug' => 'blog/nayti-eksperta-dlya-proverki/', 'title' => 'Как найти эксперта для проверки чужого заключения', 'cat' => 'review'],
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО', 'cat' => 'auto'],
    ],
    'blog/osporit-chuzhuyu-ekspertizu/index.php' => [
        ['slug' => 'blog/ekspertiza-opponenta/', 'title' => 'Экспертиза оппонента — не согласен с выводами', 'cat' => 'review'],
        ['slug' => 'blog/nayti-eksperta-dlya-proverki/', 'title' => 'Как найти эксперта для проверки чужого заключения', 'cat' => 'review'],
        ['slug' => 'blog/strahovaya-otkazala-v-vyplate/', 'title' => 'Страховая отказала в выплате', 'cat' => 'auto'],
    ],
    'blog/nayti-eksperta-dlya-proverki/index.php' => [
        ['slug' => 'blog/ekspertiza-opponenta/', 'title' => 'Экспертиза оппонента — не согласен с выводами', 'cat' => 'review'],
        ['slug' => 'blog/osporit-chuzhuyu-ekspertizu/', 'title' => 'Как оспорить чужую экспертизу в суде', 'cat' => 'review'],
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар', 'cat' => 'tovar'],
    ],
    'blog/kak-rasschitat-utsg/index.php' => [
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму', 'cat' => 'auto'],
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО', 'cat' => 'auto'],
        ['slug' => 'blog/raschet-ushcherba-posle-dtp/', 'title' => 'Расчёт ущерба после ДТП', 'cat' => 'auto'],
    ],
    'blog/raschet-ushcherba-posle-dtp/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО', 'cat' => 'auto'],
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму', 'cat' => 'auto'],
        ['slug' => 'blog/kak-rasschitat-utsg/', 'title' => 'Как рассчитать УТСГ', 'cat' => 'auto'],
    ],
    'blog/zaklyuchenie-eksperta-vs-spetsialista/index.php' => [
        ['slug' => 'blog/ekspertiza-opponenta/', 'title' => 'Экспертиза оппонента — не согласен с выводами', 'cat' => 'review'],
        ['slug' => 'blog/osporit-chuzhuyu-ekspertizu/', 'title' => 'Как оспорить чужую экспертизу в суде', 'cat' => 'review'],
        ['slug' => 'blog/nayti-eksperta-dlya-proverki/', 'title' => 'Как найти эксперта для проверки чужого заключения', 'cat' => 'review'],
    ],
];

$root = __DIR__;
$count = 0;
$errors = 0;

foreach ($relatedData as $relPath => $articles) {
    $filePath = $root . '/' . $relPath;
    
    if (!file_exists($filePath)) {
        echo "⚠️  Не найден: $relPath\n";
        $errors++;
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Проверяем, есть ли уже Related Articles
    if (strpos($content, 'related-articles-helper.php') !== false) {
        echo "✓  Уже имеет Related Articles: $relPath\n";
        continue;
    }
    
    // 1. Добавляем require в начало
    $content = preg_replace(
        '/(<!DOCTYPE html>)/',
        "<?php require_once __DIR__ . '/../../related-articles-helper.php'; \$related = new RelatedArticlesHelper(); ?>\n\$1",
        $content,
        1
    );
    
    // 2. Добавляем addArticle для каждой статьи
    foreach ($articles as $article) {
        $content = str_replace(
            '<?php $article->render(); ?>',
            "<?php \$related->add('{$article['slug']}', '{$article['title']}', '{$article['cat']}'); ?>\n    <?php \$article->render(); ?>",
            $content,
            1
        );
    }
    
    // 3. Добавляем render() перед </main>
    $search = '</main>';
    $replace = "    <?php \$related->render(); ?>\n\n  </main>";
    $content = str_replace($search, $replace, $content);
    
    // 4. Добавляем CSS
    $search = '<link rel="stylesheet" href="/assets/css/motion.css?v=9">';
    $replace = '<link rel="stylesheet" href="/assets/css/motion.css?v=9">' . "\n" . '  <link rel="stylesheet" href="/assets/css/components/related-articles.css?v=1">';
    $content = str_replace($search, $replace, $content);
    
    file_put_contents($filePath, $content);
    echo "✓  Обновлено: $relPath\n";
    $count++;
}

echo "\n==================\n";
echo "Итого: $count файлов обновлено, $errors ошибок\n";
echo "==================\n";
