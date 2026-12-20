<?php
$exclude = $exclude_slug ?? '';
$directions = [
    [
        'slug' => 'obstoyatelstva-dtp',
        'title' => 'Обстоятельства ДТП',
        'subtitle' => 'Скорость · Тормозной путь · ПДД · Время реакции',
        'desc' => 'Скорость, тормозной путь, время реакции, ПДД. 11 задач.',
        'icon' => '<path d="M5 17h2a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2z"/><path d="M19 17h2a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2z"/><path d="M7 17v2a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-2"/>'
    ],
    [
        'slug' => 'tekhnicheskoe-sostoyanie',
        'title' => 'Техническое состояние ТС',
        'subtitle' => 'Тормоза · Рулевое · Шины · Световые приборы',
        'desc' => 'Тормоза, рулевое, шины, световые приборы. 5 задач.',
        'icon' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>'
    ],
    [
        'slug' => 'sledy',
        'title' => 'Следы на ТС и месте ДТП',
        'subtitle' => 'Механизм столкновения · Траектории · Наезд',
        'desc' => 'Восстанавливаем механизм ДТП по следам: как произошло столкновение, под каким углом, какой частью ТС, каковы траектории движения до и после.',
        'icon' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>'
    ],
    [
        'slug' => 'video-zvuk',
        'title' => 'Криминалистическая экспертиза видео- и звукозаписей',
        'subtitle' => 'Видеограммы · Временные характеристики · Пространственные характеристики',
        'desc' => 'Исследование видеоизображений, условий, средств и следов видеозаписей. Определение скорости, времени, сигналов светофора.',
        'icon' => '<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>'
    ]
];
?>
<!-- 6. Виды экспертизы -->
<section class="vnesud-section vnesud-section--alt reveal" id="directions">
  <div class="container">
    <h2 class="vnesud-section__title">Другие виды автотехнической экспертизы</h2>
    <p class="vnesud-section__subtitle">Каждый вид САТЭ имеет определённый круг задач, которые могут быть решены экспертизой данного вида самостоятельно либо в комплексе с другими видами САТЭ</p>
    <div class="vnesud-directions reveal-stagger">
      <?php foreach ($directions as $dir): ?>
        <?php if ($dir['slug'] !== $exclude): ?>
        <div class="vnesud-direction">
          <svg class="vnesud-direction__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $dir['icon'] ?></svg>
          <h3 class="vnesud-direction__title"><?= $dir['title'] ?></h3>
          <p class="vnesud-direction__subtitle"><?= $dir['subtitle'] ?></p>
          <p class="vnesud-direction__desc"><?= $dir['desc'] ?></p>
          <a href="/avtotehnicheskaya/<?= $dir['slug'] ?>/" class="vnesud-direction__link">Подробнее ></a>
        </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
