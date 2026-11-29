# Разработка objektiv-expert.ru

## Быстрый старт

```bash
npm install           # установить зависимости
npm start             # локальный сервер на :8000
npm run lint          # проверка JS (ESLint)
npm run format        # форматирование (Prettier)
npm run build         # сборка в dist/
```

## Структура

- `assets/css/` — исходные CSS-файлы (modular, с @import)
- `assets/js/` — исходные JS-модули (ES modules)
- `components/` — HTML-компоненты (header, footer)
- `*.html` — страницы сайта
- `dist/` — результат сборки (npm run build)

## CSS

- `main.css` — точка входа, содержит @import для всех модулей
- `motion.css` — анимации GSAP
- Подкаталоги: `base/`, `components/`, `pages/`, `utilities/`

## JS

- `main.js` — точка входа, инициализация компонентов (ES modules)
- `modules/` — отдельные модули (ES modules)
- `lib/` — утилиты (ES modules)
- Motion/animation модули загружаются динамически через `motion-injector.js`

## Деплой

```bash
npm run build
# скопировать dist/ на хостинг
```

## Конвенции

- ES modules (import/export)
- `const` / `let` вместо `var`
- Curly braces обязательны даже для однострочных if
- Prettier: 2 пробела, semicolons, double quotes
- ESLint: eslint:recommended + project rules
