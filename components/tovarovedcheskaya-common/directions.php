<?php
$exclude = $exclude_slug ?? '';
$directions = [
    [
        'slug' => 'transportnye-sredstva',
        'title' => 'Транспортные средства',
        'subtitle' => 'Авто · Запчасти · Масла · Шины · Аккумуляторы',
        'desc' => 'Экспертиза автомобилей, запчастей, масел, шин, аккумуляторов — товарная принадлежность, пробег, стоимость.',
        'icon' => '<path d="M5 17h2a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2z"/><path d="M19 17h2a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2z"/>'
    ],
    [
        'slug' => 'stroitelnye-tovary',
        'title' => 'Строительные товары',
        'subtitle' => 'Пиломатериалы · Бетон · Кирпич · Смеси · Утеплители',
        'desc' => 'Экспертиза строительных материалов: марка, прочность, дефекты, стоимость, соответствие ГОСТ.',
        'icon' => '<path d="M2 20h20"/><path d="M5 20V10l7-7 7 7v10"/><path d="M9 20v-6h6v6"/>'
    ],
    [
        'slug' => 'oborudovanie',
        'title' => 'Машины и оборудование',
        'subtitle' => 'Станки · Оборудование · Инструмент · Комплектующие',
        'desc' => 'Экспертиза оборудования: характеристики, дефекты, безопасность, стоимость, соответствие ТЗ.',
        'icon' => '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>'
    ]
];
?>
<!-- 6. Виды экспертизы -->
<section class="vnesud-section vnesud-section--alt reveal" id="directions">
  <div class="container">
    <h2 class="vnesud-section__title">Другие виды товароведческой экспертизы</h2>
    <p class="vnesud-section__subtitle">Каждый вид экспертизы имеет определённый круг задач, которые могут быть решены экспертизой данного вида самостоятельно либо в комплексе с другими видами</p>
    <div class="vnesud-directions reveal-stagger">
      <?php foreach ($directions as $dir): ?>
        <?php if ($dir['slug'] !== $exclude): ?>
        <div class="vnesud-direction">
          <svg class="vnesud-direction__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $dir['icon'] ?></svg>
          <h3 class="vnesud-direction__title"><?= $dir['title'] ?></h3>
          <p class="vnesud-direction__subtitle"><?= $dir['subtitle'] ?></p>
          <p class="vnesud-direction__desc"><?= $dir['desc'] ?></p>
          <a href="/tovarovedcheskaya/<?= $dir['slug'] ?>/" class="vnesud-direction__link">Подробнее ></a>
        </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
