# Объектив-Эксперт — Сайт независимой экспертизы

Сайт центра независимых технических экспертиз в Барнауле (objektiv-expert.ru).

## Бренды

- **АвтоЭксперт** — автотехнические и автотовароведческие экспертизы
- **Рецензент.рус** — рецензирование экспертиз (ФЗ-73)

## Структура сайта

```
/
├── index.html                          # Главная страница
├── 404.html                            # Страница ошибки
├── privacy.html                        # Политика конфиденциальности
│
├── avtotehnicheskaya/                  # Автотехническая экспертиза (род)
│   ├── index.html                      # Основная страница
│   ├── obstoyatelstva-dtp/             # 13.1 Обстоятельства ДТП
│   ├── sledy/                          # 13.3 Трасология
│   └── tekhnicheskoe-sostoyanie/       # 13.2 Техническое состояние
│
├── avtotovarovedcheskaya/              # Автотовароведческая экспертиза (род)
│   ├── index.html                      # Основная страница
│   ├── osago/                          # В рамках ОСАГО
│   └── vne-ramki/                      # Вне рамок ОСАГО
│
├── tovarovedcheskaya/                  # Товароведческая экспертиза (род)
│   ├── index.html                      # Главная
│   ├── transportnye-sredstva/          # Транспортные средства
│   ├── stroitelnye-tovary/             # Строительные товары
│   └── oborudovanie/                   # Машины и оборудование
│
├── sudebnaya/                          # Судебная экспертиза (вид)
├── vnesudebnaya/                       # Внесудебная экспертиза (вид)
├── recenziya/                          # Рецензия на экспертизу (вид)
│
├── o-kompanii/                         # О нас
│   └── index.html                      # О компании
├── eksperty/                           # Эксперты
│   └── index.html
│
├── ceny/                               # Цены
├── faq/                                # Частые вопросы
│
├── kontakty/                           # Контакты
├── oferta/                             # Оферта
├── politika/                           # Политика конфиденциальности
├── diplomy/                            # Дипломы
├── keysy/                              # Кейсы
│
├── assets/                             # Ресурсы
├── components/                         # HTML-компоненты
└── content-extraction/                 # Справочные и контентные файлы (Markdown)
    ├── reference-materials.md          # Справочник по проекту
    └── pages/                          # Контентные файлы (32 файла)
        ├── services-autotech.md        # Автотехническая экспертиза
        ├── legal-court.md              # Судебная экспертиза
        ├── legal-informal.md           # Внесудебная экспертиза
        ├── legal-review.md             # Рецензия
        ├── services-autotrade.md       # Автотовароведческая экспертиза
        ├── services-tovarovedcheskaya.md  # Товароведческая экспертиза
        └── ...
```

## Ресурсы

### CSS (модульная архитектура)

```
assets/css/
├── main.css            # Точка входа
├── main.min.css        # Минифицированная версия
├── motion.css          # GSAP-анимации
├── motion.min.css      # Минифицированная версия
│
├── base/               # Базовые стили
│   ├── variables.css   # CSS-переменные
│   ├── reset.css       # Сброс стилей
│   ├── layout.css      # Container, section, grid
│   └── responsive.css  # Breakpoints
│
├── components/         # UI-компоненты
│   ├── header.css
│   ├── footer.css
│   ├── hero.css
│   ├── sections.css
│   ├── buttons.css
│   ├── cards.css
│   ├── forms.css
│   ├── tables.css
│   ├── steps.css
│   ├── calculator.css
│   ├── calculator-compact.css
│   ├── sticky-cta.css
│   ├── reviews.css
│   ├── guarantees.css
│   ├── faq.css
│   ├── contacts.css
│   ├── tabs.css
│   ├── cta-about.css
│   ├── pricing.css
│   ├── animations.css
│   ├── services-cards.css
│   ├── case-card.css
│   ├── hero-extended.css
│   └── ...
│
├── pages/              # Стили для конкретных страниц
│   ├── about.css
│   └── index.css
│
└── utilities/          # Утилитарные классы
    └── utilities.css
```

### JavaScript (модульная архитектура)

```
assets/js/
├── main.js             # Основной файл
├── lib/
│   └── utils.js        # Утилиты
├── modules/            # Модули
│   ├── burger.js       # Бургер-меню
│   ├── calculator.js   # Калькулятор стоимости
│   ├── components-loader.js  # Загрузка header/footer
│   ├── faq.js          # FAQ аккордеон
│   ├── smooth-scroll.js # Плавная прокрутка
│   ├── tabs.js         # Табы
│   ├── scroll-animations.js  # Анимации при скролле
│   ├── motion-injector.js    # GSAP-анимации
│   ├── motion.js       # Motion-дизайн
│   ├── 3d-cards.js     # 3D-карточки
│   ├── marquee.js      # Бегущая строка
│   ├── clip-reveals.js # Clip-reveal анимации
│   ├── page-transitions.js   # Переходы между страницами
│   ├── scroll-velocity.js    # Scroll velocity
│   ├── lenis-scroll.js       # Smooth scroll (Lenis)
│   ├── webgl-gradient.js     # WebGL градиенты
│   ├── custom-cursor.js      # Кастомный курсор
│   ├── animated-icons.js     # Анимированные иконки
│   ├── form-micro-interactions.js  # Микро-взаимодействия форм
│   ├── section-spotlight.js  # Spotlight секций
│   ├── section-transitions.js # Переходы секций
│   ├── header.js             # Логика header
│   ├── diplomas.js           # Анимация дипломов
│   ├── review-motion.js      # Motion для review
│   ├── card-glare.js         # Glare-эффект карточек
│   ├── gsap-loader.js        # Загрузчик GSAP
│   └── components.js         # Общие компоненты
│
└── *.min.js          # Минифицированные копии (дубли в корне)
```

## Зависимости

```json
{
  "dependencies": {
    "@fontsource/inter": "^5.3.0"
  },
  "devDependencies": {
    "eslint": "^8.56.0",
    "prettier": "^3.2.0",
    "terser": "^5.51.2"
  }
}
```

## Скрипты

```bash
npm run lint    # ESLint
npm run format  # Prettier
```

## Breakpoints

| Breakpoint | Устройство |
|------------|------------|
| ≥1025px    | Десктоп    |
| ≤1024px    | Планшеты   |
| ≤768px     | Мобильные  |
| ≤480px     | Маленькие мобильные |

## Компоненты

Header и footer загружаются динамически через `components-loader.js` из файлов `components/header.html` и `components/footer.html`.

## Локальная разработка

```powershell
# 1. Установить зависимости
npm install

# 2. Запустить сервер (рекомендуется)
node server.js
# или через PHP
npm run dev

# 3. Открыть http://localhost:8000
```

`server.js` — Node.js сервер с SPA-роутингом, BOM-stripping, правильными MIME-типами.
`npm run dev` — PHP встроенный сервер через `router.php`.

### Сборка

```powershell
# Сборка CSS/JS через Vite + копирование статики в dist/
npm run build
# или
node build.js
```

Результат — директория `dist/`, готовая к деплою.

## Деплой на продакшн

Подробная документация: [DEPLOYMENT.md](DEPLOYMENT.md)

### Быстрый деплой

```powershell
python deploy_ftp.py
```

Автоматически выгружает файлы на FTP, исключая dev-файлы (`node_modules`, `.git`, скрипты и т.д.).

### Проверка соответствия

```powershell
python compare_ftp_direct.py
```

Сравнивает файлы на FTP с локальными без скачивания.

### Параметры FTP

| Параметр | Значение |
|----------|----------|
| Сервер | `ruvip69.hostiman.ru:21` |
| Логин | `s277847` |
| Корень | `/www/exper` |

## Готовность к миграции

Проект готов к переносу в CMS 1С-Битрикс. Структура страниц плоская и логична для переноса в инфоблоки `bitrix:news`.
