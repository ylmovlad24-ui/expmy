# Деплой сайта «Независимая экспертиза» на хостинг HostiMan

## Параметры сервера

| Параметр | Значение |
|----------|----------|
| FTP сервер | `ruvip69.hostiman.ru` |
| FTP порт | `21` |
| Логин | `s277847` |
| Пароль | `!Vlad752312` |
| Путь на хостинге | `/www/exper/` |

## Быстрый старт (одна команда)

После внесения изменений в исходные файлы:

```bash
cd C:\Users\Анна\IdeaProjects\expmy
node build.js
python upload_ftp.py
```

Готово — сайт обновлён.

## Пошаговая инструкция

### Шаг 1: Внесите изменения

Редактируйте файлы в исходной структуре проекта (не в `dist/`!):

```
C:\Users\Анна\IdeaProjects\expmy\
├── index.html                    ← главная страница
├── assets/
│   ├── css/
│   │   ├── main.css              ← основные стили
│   │   ├── motion.css            ← анимации
│   │   ├── pages/                ← стили для отдельных страниц
│   │   └── components/           ← стили компонентов (header, footer и т.д.)
│   ├── js/
│   │   ├── main.js               ← основной скрипт
│   │   ├── modules/              ← модули (burger, tabs, faq и т.д.)
│   │   └── lib/                  ← утилиты
│   └── fonts/                    ← шрифты
├── components/
│   ├── header.html               ← шапка сайта
│   └── footer.html               ← подвал сайта
└── [направление]/                ← разделы (avtotehnicheskaya/, ceny/ и т.д.)
    └── index.html
```

### Шаг 2: Соберите проект

```bash
cd C:\Users\Анна\IdeaProjects\expmy
node build.js
```

Build создаст оптимизированную версию в папке `dist/`:
- CSS и JS минифицируются через Vite
- Копируются все статические файлы
- Копируются компоненты, шрифты, CSS pages/components

**Что должно появиться в `dist/`:**
```
dist/
├── index.html
├── 404.html
├── assets/
│   ├── css/
│   │   ├── main.css              ← минифицированный
│   │   ├── motion.css
│   │   ├── pages/                ← стили страниц
│   │   └── components/           ← стили компонентов
│   ├── js/
│   │   ├── main.js
│   │   ├── modules/              ← все модули
│   │   └── lib/
│   └── fonts/                    ← шрифты
├── components/
│   ├── header.html
│   └── footer.html
└── [направления]/...
```

### Шаг 3: Загрузите на сервер

```bash
python upload_ftp.py
```

Скрипт загрузит все файлы из `dist/` в `/www/exper/` на хостинге.

### Шаг 4: Проверьте

1. Откройте сайт в браузере
2. Нажмите **Ctrl+Shift+R** (жёсткое обновление, очистит кэш)
3. Откройте DevTools (F12) → Console
4. Убедитесь что нет ошибок 404

## Структура сайта

### Разделы (31 страница)

| Раздел | Путь | CSS страницы |
|--------|------|--------------|
| Главная | `/` | — |
| Автотехническая | `/avtotehnicheskaya/` | `pages/avtotehnicheskaya.css` |
| └ Обстоятельства ДТП | `/avtotehnicheskaya/obstoyatelstva-dtp/` | — |
| └ Техническое состояние | `/avtotehnicheskaya/tekhnicheskoe-sostoyanie/` | — |
| └ Следы | `/avtotehnicheskaya/sledy/` | — |
| └ Дорога | `/avtotehnicheskaya/doroga/` | — |
| Автотовароведческая | `/avtotovarovedcheskaya/` | `pages/avtotovarovedcheskaya.css` |
| └ В рамках ОСАГО | `/avtotovarovedcheskaya/osago/` | — |
| └ Вне рамок ОСАГО | `/avtotovarovedcheskaya/vne-ramki/` | — |
| Узлы и агрегаты | `/uzly-i-agregaty/` | — |
| Товароведческая B2B | `/tovarovedcheskaya-b2b/` | `pages/tovarovedcheskaya-b2b.css` |
| └ Транспорт | `/tovarovedcheskaya-b2b/transport/` | — |
| └ Строительные товары | `/tovarovedcheskaya-b2b/construction/` | — |
| └ Оборудование | `/tovarovedcheskaya-b2b/equipment/` | — |
| Судебная | `/sudebnaya/` | — |
| Внесудебная | `/vnesudebnaya/` | `pages/vnesudebnaya.css` |
| Рецензия | `/recenziya/` | — |
| Цены | `/ceny/` | `pages/category-detail.css` |
| Эксперты | `/eksperty/` | `pages/category-shared-base.css` |
| О компании | `/o-kompanii/` | `pages/about.css` |
| Дипломы | `/diplomy/` | `pages/diplomy.css` |
| Партнёры | `/partners/` | — |
| FAQ | `/faq/` | — |
| Контакты | `/kontakty/` | — |
| Политика конфиденциальности | `/politika/` | `pages/privacy.css` |
| Публичная оферта | `/oferta/` | — |
| Рецензии для юристов | `/recenzii-dlya-yuristov/` | — |
| Спасибо | `/spasibo/` | — |
| досудебные для юрфирмы | `/dosudebnye-dlya-yurfirmy/` | — |
| юристам | `/yuristam/` | `pages/yuristam.css` |

### Подключённые JS модули

**Все страницы:**
- `modules/components.js` — загрузка header/footer
- `modules/path-utils.js` — утилиты путей
- `modules/burger.js` — мобильное меню
- `modules/motion-injector.js` — анимации

**Стандартный набор (11 страниц):**
- `modules/faq.js` — аккордеон FAQ
- `modules/smooth-scroll.js` — плавный скролл
- `modules/scroll-animations.js` — анимации при скролле
- `modules/main.js` — основной скрипт

**Расширенный набор (12 страниц):**
- Всё из стандартного +
- `modules/3d-cards.js` — 3D карточки
- `modules/webgl-gradient.js` — WebGL градиенты
- `modules/uni-steps-motion.js` — анимация шагов

**Минимальный набор (5 страниц):**
- Только базовые модули

## Важные правила

### 1. Никогда не редактируйте `dist/` напрямую

`dist/` — автоматически генерируемая папка. Все изменения вносите в исходные файлы.

### 2. Используйте относительные пути

**Правильно:**
```html
<link rel="stylesheet" href="assets/css/main.css">
<script src="assets/js/modules/burger.js"></script>
<a href="avtotehnicheskaya/">Автотехническая</a>
```

**Неправильно:**
```html
<link rel="stylesheet" href="/assets/css/main.css">
<script src="/assets/js/modules/burger.js"></script>
<a href="/avtotehnicheskaya/">Автотехническая</a>
```

### 3. Новые страницы

Чтобы добавить новую страницу:

1. Создайте директорию: `название-страницы/`
2. Создайте `index.html` внутри
3. Скопируйте структуру head/body от другой страницы
4. Добавьте CSS если нужно: `assets/css/pages/название.css`
5. Запустите `node build.js` — страница автоматически попадёт в `dist/`

### 4. Новые CSS стили

- **Общие стили** → `assets/css/main.css`
- **Стили для компонента** (header, footer, cards) → `assets/css/components/`
- **Стили для страницы** → `assets/css/pages/`

### 5. Новые JS модули

- Создайте файл в `assets/js/modules/`
- Подключите в `index.html` нужной страницы:
  ```html
  <script src="assets/js/modules/ваш-модуль.js" defer></script>
  ```

## Решение проблем

### CSS/JS отдают 404

1. Проверьте что запустили `node build.js`
2. Проверьте что запустили `python upload_ftp.py`
3. Очистите кэш браузера (Ctrl+Shift+R)

### Header/footer не отображаются

1. Проверьте наличие файлов:
   ```bash
   dir dist\components\
   ```
2. Если файлов нет — проверьте `build.js` (должен копировать `components/`)
3. Загрузите заново: `python upload_ftp.py`

### Стили не применяются

1. Проверьте что CSS файл подключён в `index.html`
2. Проверьте что файл есть в `dist/assets/css/`
3. Проверьте что файл загружен на сервер

### Изменения не видны после загрузки

1. Нажмите **Ctrl+Shift+R** для жёсткого обновления
2. Проверьте Network DevTools — убедитесь что грузятся новые файлы

## Файлы проекта

| Файл | Назначение |
|------|-----------|
| `build.js` | Сборка проекта (Vite + копирование файлов) |
| `upload_ftp.py` | Загрузка на хостинг через FTP |
| `package.json` | Зависимости и скрипты |
| `vite.config.js` | Настройки Vite |
| `.htaccess` | Настройки Apache (MIME типы, редиректы, кэширование) |

## Скрипты в package.json

```bash
npm run build          # аналог: node build.js
npm run dev            # локальный сервер (npx serve . -s -l 8000)
npm run lint           # проверка ESLint
npm run format         # форматирование Prettier
```

## Контакты хостинга

- Панель управления: https://panel.hostiman.ru
- Поддержка: https://hostiman.ru/support
