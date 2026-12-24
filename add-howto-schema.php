<?php
/**
 * Добавление HowTo Schema на пошаговые статьи блога
 */

require_once __DIR__ . '/howto-helper.php';

$howtoData = [
    'blog/kak-poluchit-vyplatu-po-osago/index.php' => [
        'name' => 'Как получить полную выплату по ОСАГО',
        'desc' => 'Пошаговая инструкция по получению полной выплаты по ОСАГО через независимую экспертизу.',
        'time' => 'PT30M',
        'steps' => [
            'Получить страховое заключение' => 'Запросите акт осмотра и расчет у страховой компании.',
            'Провести независимую экспертизу' => 'Проверьте расчет по рыночным ценам.',
            'Найти занижения' => 'Сравните цены, нормо-часы, износ.',
            'Подготовить претензию' => 'Направьте страховой с рецензией.',
            'Обратиться в суд' => 'Взыщите разницу и неустойку.',
        ],
    ],
    'blog/kak-proverit-mashinu-pered-pokupkoy/index.php' => [
        'name' => 'Как проверить машину перед покупкой',
        'desc' => 'Чек-лист из 15 пунктов для проверки автомобиля перед покупкой.',
        'time' => 'PT45M',
        'steps' => [
            'Проверить пробег' => 'Узнайте реальный пробег через базы ГИБДД и сервисов.',
            'Проверить VIN' => 'Проверьте историю автомобиля по VIN.',
            'Осмотреть кузов' => 'Проверьте толщину лакокрасочного покрытия.',
            'Проверить двигатель' => 'Оцените состояние двигателя и трансмиссии.',
            'Проверить документы' => 'Проверьте ПТС, СТС, отсутствие ограничений.',
        ],
    ],
    'blog/magazin-ne-primayet-vozvrat/index.php' => [
        'name' => 'Что делать, если магазин не принимает возврат товара',
        'desc' => 'Пошаговая инструкция по возврату товара ненадлежащего качества.',
        'time' => 'PT20M',
        'steps' => [
            'Написать претензию' => 'Составьте претензию в 2 экземплярах.',
            'Провести экспертизу' => 'Закажите независимую экспертизу.',
            'Направить претензию' => 'Отправьте претензию с экспертизой.',
            'Обратиться в Роспотребнадзор' => 'Подайте жалобу.',
            'Обратиться в суд' => 'Взыщите стоимость товара и штраф.',
        ],
    ],
];

$root = __DIR__;
$count = 0;

foreach ($howtoData as $relPath => $config) {
    $filePath = $root . '/' . $relPath;
    
    if (!file_exists($filePath)) {
        echo "⚠️  Не найден: $relPath\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Проверяем, есть ли уже HowTo Schema
    if (strpos($content, 'howto-helper.php') !== false) {
        echo "✓  Уже имеет HowTo Schema: $relPath\n";
        continue;
    }
    
    // Добавляем require в начало
    $content = preg_replace(
        '/(<!DOCTYPE html>)/',
        "<?php require_once __DIR__ . '/../../howto-helper.php'; \$howto = new HowToHelper('{$config['name']}', '{$config['desc']}', '{$config['time']}'); ?>\n\$1",
        $content,
        1
    );
    
    // Добавляем addStep для каждого шага
    foreach ($config['steps'] as $stepName => $stepText) {
        $content = str_replace(
            '<?php $article->render(); ?>',
            "<?php \$howto->addStep('$stepName', '$stepText'); ?>\n    <?php \$article->render(); ?>",
            $content,
            1
        );
    }
    
    // Добавляем render() после Article Schema
    $content = str_replace(
        '</script>',
        "</script>\n\n  <?php \$howto->render(); ?>",
        $content,
        1
    );
    
    file_put_contents($filePath, $content);
    echo "✓  Обновлено: $relPath\n";
    $count++;
}

echo "\n==================\n";
echo "Итого: $count файлов обновлено\n";
echo "==================\n";
