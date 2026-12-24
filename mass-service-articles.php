<?php
/**
 * Массовая интеграция блока "Полезные статьи" на страницы услуг
 */

$serviceArticles = [
    'avtotehnicheskaya/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО'],
        ['slug' => 'blog/ekspertiza-skorosti-pri-dtp/', 'title' => 'Экспертиза скорости автомобиля при ДТП'],
        ['slug' => 'blog/vozmozhnost-izbezhat-dtp/', 'title' => 'Была ли возможность избежать ДТП'],
    ],
    'avtotehnicheskaya/obstoyatelstva-dtp/index.php' => [
        ['slug' => 'blog/dtp-ne-vinovat-vmensyayut/', 'title' => 'В ДТП виноваты не вы — но вменяют'],
        ['slug' => 'blog/ne-uspel-zatormozhit/', 'title' => 'Не успел затормозить — как доказать что не виноват'],
        ['slug' => 'blog/vosstanovit-dtp-po-zapyasyam/', 'title' => 'Как восстановить картину ДТП по видеорегистратору'],
    ],
    'avtotehnicheskaya/tekhnicheskoe-sostoyanie/index.php' => [
        ['slug' => 'blog/ekspertiza-nekachestvennogo-remonta/', 'title' => 'Экспертиза после некачественного ремонта'],
        ['slug' => 'blog/proverka-kachestva-remonta/', 'title' => 'Как проверить качество ремонта после ДТП'],
        ['slug' => 'blog/spor-s-avtoservisom/', 'title' => 'Спор с автосервисом за некачественный ремонт'],
    ],
    'avtotovarovedcheskaya/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО'],
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму'],
        ['slug' => 'blog/kak-rasschitat-utsg/', 'title' => 'Как рассчитать УТСГ'],
    ],
    'avtotovarovedcheskaya/osago/index.php' => [
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО'],
        ['slug' => 'blog/raschet-ushcherba-posle-dtp/', 'title' => 'Расчёт ущерба после ДТП'],
        ['slug' => 'blog/strahovaya-otkazala-v-vyplate/', 'title' => 'Страховая отказала в выплате'],
    ],
    'avtotovarovedcheskaya/kasko/index.php' => [
        ['slug' => 'blog/kasko-ne-zaplatila-polnuyu-summu/', 'title' => 'Страховая по КАСКО не заплатила полную сумму'],
        ['slug' => 'blog/kak-poluchit-vyplatu-po-osago/', 'title' => 'Страховая занизила выплату по ОСАГО'],
        ['slug' => 'blog/raschet-ushcherba-posle-dtp/', 'title' => 'Расчёт ущерба после ДТП'],
    ],
    'tovarovedcheskaya/transportnye-sredstva/index.php' => [
        ['slug' => 'blog/kak-proverit-mashinu-pered-pokupkoy/', 'title' => 'Как проверить машину перед покупкой'],
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар'],
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день'],
    ],
    'tovarovedcheskaya/stroitelnye-tovary/index.php' => [
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар'],
        ['slug' => 'blog/magazin-ne-primayet-vozvrat/', 'title' => 'Магазин не принимает возврат товара'],
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день'],
    ],
    'tovarovedcheskaya/oborudovanie/index.php' => [
        ['slug' => 'blog/oborudovanie-slamalos-v-pervyy-den/', 'title' => 'Оборудование сломалось в первый день'],
        ['slug' => 'blog/prodali-nekachestvennyy-tovar/', 'title' => 'Продали некачественный товар'],
        ['slug' => 'blog/proverka-kachestva-remonta/', 'title' => 'Как проверить качество ремонта после ДТП'],
    ],
];

$root = __DIR__;
$count = 0;
$errors = 0;

foreach ($serviceArticles as $relPath => $articles) {
    $filePath = $root . '/' . $relPath;
    
    if (!file_exists($filePath)) {
        echo "⚠️  Не найден: $relPath\n";
        $errors++;
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Проверяем, есть ли уже Service Articles
    if (strpos($content, 'service-articles-helper.php') !== false) {
        echo "✓  Уже имеет Service Articles: $relPath\n";
        continue;
    }
    
    // 1. Добавляем require в начало
    $content = preg_replace(
        '/(<!DOCTYPE html>)/',
        "<?php require_once __DIR__ . '/../../service-articles-helper.php'; \$serviceArticles = new ServiceArticlesHelper(); ?>\n\$1",
        $content,
        1
    );
    
    // 2. Добавляем addArticle для каждой статьи
    foreach ($articles as $article) {
        $content = str_replace(
            '<?php $geo->renderRemoteSection(); ?>',
            "<?php \$serviceArticles->add('{$article['slug']}', '{$article['title']}'); ?>\n    <?php \$geo->renderRemoteSection(); ?>",
            $content,
            1
        );
    }
    
    // 3. Добавляем render() перед </main>
    $search = '<?php $geo->renderRemoteSection(); ?>';
    $replace = "    <?php \$serviceArticles->render(); ?>\n\n    <?php \$geo->renderRemoteSection(); ?>";
    $content = str_replace($search, $replace, $content);
    
    // 4. Добавляем CSS
    $search = '<link rel="stylesheet" href="/assets/css/pages/avtotech-common.css?v=1">';
    $replace = '<link rel="stylesheet" href="/assets/css/pages/avtotech-common.css?v=1">' . "\n" . '  <link rel="stylesheet" href="/assets/css/components/service-articles.css?v=1">';
    $content = str_replace($search, $replace, $content);
    
    file_put_contents($filePath, $content);
    echo "✓  Обновлено: $relPath\n";
    $count++;
}

echo "\n==================\n";
echo "Итого: $count файлов обновлено, $errors ошибок\n";
echo "==================\n";
