import fs from 'fs';
import path from 'path';

const pages = {
  sudebnaya: {
    path: 'sudebnaya/index.html',
    badges: [
      '<span class="cat-hero__badge">Ходатайство о назначении</span>',
      '<span class="cat-hero__badge">Депозит суда</span>',
      '<span class="cat-hero__badge">Защита в суде под подписку</span>'
    ],
    heroActions: `<a href="tel:+79059830969" class="btn btn--primary">?? Бесплатная консультация</a>
          <a href="kontakty/" class="btn btn--outline">Обсудить дело</a>`,
    faqPrice: `<details class="cat-faq-item">
            <summary class="cat-faq-item__summary">Сколько стоит судебная экспертиза?</summary>
            <div class="cat-faq-item__answer">Судебная экспертиза от 15 000 ₽. Точная стоимость зависит от рода экспертизы и сложности. Бесплатная оценка материалов — без обязательств. <a href="ceny/" style="color: var(--accent);">Полная таблица цен ></a></div>
          </details>`,
    cases: [
      {
        title: 'Ходатайство о назначении судебной экспертизы по ДТП',
        text: ['<strong>Было:</strong> Суд отказался назначать экспертизу по ходатайству оппонента'],
        action: ['<strong>Сделали:</strong> Подготовили ходатайство с 12 вопросами, обосновали необходимость'],
        result: ['<strong>Итог:</strong> Суд назначил экспертизу, выводы подтвердили позицию клиента']
      },
      {
        title: 'Оспаривание чужой судебной экспертизы',
        text: ['<strong>Было:</strong> Оппонент представил экспертизу с нарушением ст. 79 ГПК РФ'],
        action: ['<strong>Сделали:</strong> Подготовили ходатайство с вопросами, эксперт защитил заключение в суде'],
        result: ['<strong>Итог:</strong> Суд принял заключение клиента в качестве доказательства']
      },
      {
        title: 'Судебная товароведческая экспертиза по спору о качестве',
        text: ['<strong>Было:</strong> Поставщик оспорил заключение, представил свою экспертизу'],
        action: ['<strong>Сделали:</strong> Эксперт подготовил пояснения, доказал расхождения с договором'],
        result: ['<strong>Итог:</strong> Поставщик заменил оборудование без дополнительных судебных расходов']
      }
    ]
  },
  vnesudebnaya: {
    path: 'vnesudebnaya/index.html',
    badges: [
      '<span class="cat-hero__badge">Объективная оценка</span>',
      '<span class="cat-hero__badge">Фиксация в договоре</span>',
      '<span class="cat-hero__badge">Рекомендации по действиям</span>'
    ],
    heroActions: `<a href="tel:+79059830969" class="btn btn--primary">?? Бесплатная консультация</a>
          <a href="kontakty/" class="btn btn--outline">Получить оценку</a>`,
    faqPrice: `<details class="cat-faq-item">
            <summary class="cat-faq-item__summary">Сколько стоит внесудебная экспертиза?</summary>
            <div class="cat-faq-item__answer">Внесудебная экспертиза от 8 000 ₽. Точная стоимость зависит от рода экспертизы и сложности. Бесплатная оценка материалов — без обязательств. <a href="ceny/" style="color: var(--accent);">Полная таблица цен ></a></div>
          </details>`,
    cases: [
      {
        title: 'Спор о размере выплаты по ОСАГО',
        text: ['<strong>Было:</strong> Страховая выплатила на 40% меньше реальной стоимости ремонта'],
        action: ['<strong>Сделали:</strong> Внесудебная автотехническая экспертиза, расчёт реальной стоимости'],
        result: ['<strong>Итог:</strong> Урегулирование без суда, доплата по претензии — 180 000 ₽']
      },
      {
        title: 'B2B-спор о качестве оборудования',
        text: ['<strong>Было:</strong> Поставщик отказался принимать претензию, ссылался на эксплуатацию'],
        action: ['<strong>Сделали:</strong> Товароведческая экспертиза, доказали производственный брак'],
        result: ['<strong>Итог:</strong> Поставщик заменил оборудование за свой счёт']
      },
      {
        title: 'Оспаривание чужого заключения',
        text: ['<strong>Было:</strong> Оппонент представил экспертизу с завышенной методикой расчёта УТС'],
        action: ['<strong>Сделали:</strong> Рецензия на заключение оппонента, подготовили собственное заключение'],
        result: ['<strong>Итог:</strong> Суд принял заключение клиента в качестве доказательства']
      }
    ]
  },
  recenziya: {
    path: 'recenziya/index.html',
    badges: [
      '<span class="cat-hero__badge">Бесплатная оценка</span>',
      '<span class="cat-hero__badge">Письменная рецензия</span>',
      '<span class="cat-hero__badge">Защита в суде под подписку</span>'
    ],
    heroActions: `<a href="tel:+79059830969" class="btn btn--primary">?? Бесплатная консультация</a>
          <a href="kontakty/" class="btn btn--outline">Прислать заключение</a>`,
    faqPrice: `<details class="cat-faq-item">
            <summary class="cat-faq-item__summary">Сколько стоит письменная рецензия?</summary>
            <div class="cat-faq-item__answer">Автотехническая от 12 000 ₽ / товароведческая от 10 000 ₽. Бесплатная оценка перспектив — без обязательств. <a href="ceny/" style="color: var(--accent);">Полная таблица цен ></a></div>
          </details>`,
    cases: [
      {
        title: 'ДТП — рецензия на экспертизу оппонента',
        text: ['<strong>Было:</strong> Эксперт оппонента сказал, что вы виноваты в ДТП'],
        action: ['<strong>Сделали:</strong> Рецензия — нашли 12 нарушений методологии'],
        result: ['<strong>Итог:</strong> Суд назначил повторную экспертизу, и дело изменилось']
      },
      {
        title: 'Страховой спор — рецензия на оценку',
        text: ['<strong>Было:</strong> Страховая представила экспертизу в свою пользу'],
        action: ['<strong>Сделали:</strong> Рецензия — нашли занижение стоимости на 65%'],
        result: ['<strong>Итог:</strong> Суд взыскал 410 000 ₽ разницы']
      },
      {
        title: 'Рецензия на экспертизу дилера',
        text: ['<strong>Было:</strong> Дилер Toyota говорил «ваша вина». Экспертиза показала эксплуатацию.'],
        action: ['<strong>Сделали:</strong> Рецензия — за 2 часа показали производственный брак турбины'],
        result: ['<strong>Итог:</strong> Дилер извинился и всё оплатил']
      }
    ]
  }
};

// CTA section template
const ctaSection = `
    <!-- CTA Section -->
    <section class="cat-cta-section reveal">
      <div class="container cat-cta__inner">
        <div class="cat-cta__text">
          <h2 class="cat-cta__title">Обсудить вашу задачу</h2>
          <p class="cat-cta__desc">Бесплатно оценим перспективы и предложим формат работы</p>
        </div>
        <form class="cat-cta__form" action="/api/contact" method="POST">
          <div class="cat-cta__fields">
            <input type="text" name="name" placeholder="Ваше имя" required>
            <input type="tel" name="phone" placeholder="Телефон" required>
            <input type="email" name="email" placeholder="Email">
          </div>
          <textarea name="message" placeholder="Опишите задачу" rows="3"></textarea>
          <label class="cat-cta__agree">
            <input type="checkbox" required>
            <span>Согласен на обработку персональных данных</span>
          </label>
          <button type="submit" class="cat-cta__btn">Отправить</button>
          <p class="cat-cta__note">Ответим в течение 30 минут</p>
        </form>
      </div>
    </section>
`;

function buildCasesHTML(cases) {
  return cases.map(c => `
          <div class="cat-case">
            <h3 class="cat-case__title">${c.title}</h3>
            ${c.text.map(t => `<p class="cat-case__text">${t}</p>`).join('\n')}
            ${c.action.map(a => `<p class="cat-case__text">${a}</p>`).join('\n')}
            <p class="cat-case__result">${c.result.map(r => r).join('')}</p>
          </div>`).join('\n');
}

function updatePage(key) {
  const page = pages[key];
  const content = fs.readFileSync(page.path, 'utf-8');
  let updated = content;

  // 1. Update badges in hero
  const badgeRegex = /<div class="cat-hero__badges">[\s\S]*?<\/div>/;
  const badgeHTML = `<div class="cat-hero__badges">\n          ${page.badges.join('\n          ')}\n        </div>`;
  updated = updated.replace(badgeRegex, badgeHTML);

  // 2. Update hero actions (add phone button)
  const actionsRegex = /<div class="cat-hero__actions">[\s\S]*?<\/div>/;
  const actionsHTML = `<div class="cat-hero__actions">\n          ${page.heroActions}\n        </div>`;
  updated = updated.replace(actionsRegex, actionsHTML);

  // 3. Update cases section
  const casesRegex = /<section class="cat-section cat-section--alt reveal"[^>]*id="cases"[^>]*>[\s\S]*?<!-- 6\./;
  const casesHTML = `    <!-- 5. Примеры из практики -->\n    <section class="cat-section cat-section--alt reveal" id="cases">\n      <div class="container">\n        <h2 class="cat-section__title">Примеры из практики</h2>\n        <div class="cat-cases reveal-stagger">\n${buildCasesHTML(page.cases)}\n        </div>\n      </div>\n    </section>\n\n    <!-- 6.`;
  updated = updated.replace(casesRegex, casesHTML);

  // 4. Update FAQ - add price question
  const faqRegex = /(<details class="cat-faq-item">[\s\S]*?<\/details>)\n\n  <\/main>/;
  updated = updated.replace(faqRegex, `${page.faqPrice}\n\n  </main>`);

  // 5. Add CTA section before </main>
  updated = updated.replace(/<\/main>/, `${ctaSection}\n\n  </main>`);

  fs.writeFileSync(page.path, updated, 'utf-8');
  console.log(`Updated: ${page.path}`);
}

// Update all pages
Object.keys(pages).forEach(key => updatePage(key));
console.log('Done!');
