# Документация по деплою и локальной разработке

## Содержание

- [Локальная разработка](#локальная-разработка)
  - [Быстрый старт](#быстрый-старт)
  - [Варианты локальных серверов](#варианты-локальных-серверов)
  - [Сборка проекта (Vite)](#сборка-проекта-vite)
- [Деплой на продакшн (FTP)](#деплой-на-продакшн-ftp)
  - [Параметры подключения](#параметры-подключения)
  - [Ручная выгрузка через PowerShell](#ручная-выгрузка-через-powershell)
  - [Автоматическая выгрузка (deploy_ftp.py)](#автоматическая-выгрузка-deploy_ftppy)
  - [Синхронизация локального с FTP](#синхронизация-локального-с-ftp)
- [Чек-лист перед деплоем](#чек-лист-перед-деплоем)
- [Известные проблемы и решения](#известные-проблемы-и-решения)

---

## Локальная разработка

### Быстрый старт

```powershell
# 1. Установить зависимости
npm install

# 2. Запустить локальный сервер
node server.js
# или
npm run dev

# 3. Открыть http://localhost:8000
```

### Варианты локальных серверов

| Скрипт | Описание |
|--------|----------|
| `node server.js` | Node.js HTTP-сервер (ESM). SPA-роутинг, BOM-stripping, правильные MIME-типы с charset | 8000 |
| `npm run dev` | PHP встроенный сервер (`php -S localhost:8000 router.php`) | 8000 |

**Рекомендация:** Используйте `node server.js` — корректно обрабатывает директории (автоматически подставляет `index.html`), имеет защиту от path traversal и правильные MIME-типы с UTF-8.

### Сборка проекта (Vite)

```powershell
# Установить зависимости
npm install

# Запустить Vite-сборку (CSS минификация + копирование статических файлов в dist/)
npm run build
# или
node build.js
```

Результат сборки — директория `dist/`, готовая к деплою.

**Что делает `build.js`:**
1. Запускает Vite для минификации CSS (`main.css`, `motion.css`)
2. Копирует все статические файлы (`index.html`, `404.html`, `favicon.svg`, `robots.txt`, `sitemap.xml`, `.htaccess`)
3. Копирует все директории-страницы (`avtotehnicheskaya/`, `ceny/`, `kontakty/` и т.д.)
4. Копирует `assets/fonts`, `assets/js`, `components`, `assets/css/pages`, `assets/css/components`

**Важно:** После сборки деплоить нужно содержимое `dist/`, а не корень проекта.

---

## Деплой на продакшн (FTP)

### Параметры подключения

| Параметр | Значение |
|----------|----------|
| Сервер | `ruvip69.hostiman.ru` |
| Порт | `21` |
| Логин | `s277847` |
| Пароль | `!Vlad752312` |
| Корень на сервере | `/www/exper` |

### Ручная выгрузка через PowerShell

Можно использовать FileZilla, WinSCP, или любой FTP-клиент. Подключайтесь по SFTP/FTP с указанными параметрами и выгружайте файлы в `/www/exper`.

### Автоматическая выгрузка (deploy_ftp.py)

```powershell
python deploy_ftp.py
```

Скрипт автоматически:
- Подключается к FTP-серверу
- Рекурсивно обходит корень проекта
- Пропускает dev-файлы (см. ниже список исключаемых)
- Создаёт директории на сервере
- Загружает файлы через `STOR`
- Выводит прогресс в консоль и в `deploy_progress.txt`

**Исключаемые директории:**
```
.git, .gigacode, .gigacode_vsc, .gigaide, archive, content-extraction,
assets/js/lib, _ftp_sync, _ftp_download, node_modules, .idea
```

**Исключаемые файлы (корень):**
```
.gitignore, .eslintrc.json, .eslintignore, .prettierrc, .prettierignore,
.git-commit-msg.txt, package.json, package-lock.json, vite.config.js,
build.js, update_pages.js, server.js, local-server.cjs, router.php,
config.php, README.md, robots.txt, sitemap.xml, verify-avto.txt,
404.html, .htaccess, index.php, compare_ftp.py, download_ftp.py,
upload_ftp.py, show_ftp_structure.py, update_from_ftp.py,
compare_ftp_direct.py, ftp_cmd.txt, ftp_cmd2.txt, _ftp_download,
download_output.txt, exper.tar.gz, add_bitrix.py, add_metrika.py,
cleanup_duplicates.py, fix-noscript.py, fix-noscript.ps1, convert.ps1,
update-css-versions.py, fix-paths.py, fix-tovarovedcheskaya.py
```

### Синхронизация локального с FTP

Для проверки соответствия файлов на сервере и локально:

```powershell
python compare_ftp_direct.py
```

Скрипт сравнивает список файлов на FTP с локальными без скачивания содержимого.

---

## Чек-лист перед деплоем

- [ ] Запустить линтинг: `npm run lint`
- [ ] Запустить форматирование: `npm run format`
- [ ] Убедиться, что все изменения закоммичены в Git
- [ ] Проверить локально через `node server.js`
- [ ] Запустить выгрузку: `python deploy_ftp.py`
- [ ] Проверить прогресс в `deploy_progress.txt`
- [ ] Открыть сайт в браузере и проверить работу

---

## Известные проблемы и решения

### 1. Ошибка `Cannot read properties of null` в JS-модулях

**Проблема:** При обращении к DOM-элементам, которые ещё не существуют на странице (например, lightbox, создаваемый динамически), скрипт падает с ошибкой `Cannot read read properties of null`.

**Решение:** Всегда проверяйте существование элемента перед привязкой обработчиков:

```javascript
// Плохо:
lightboxEl.addEventListener('click', handler);

// Хорошо:
if (lightboxEl) {
    lightboxEl.addEventListener('click', handler);
}
```

**Кэш браузера:** После исправления обязательно сделайте `Ctrl+Shift+R` (жёсткую перезагрузку), иначе браузер может подгрузить старый кэшированный `.js` файл.

### 2. Виснет FTP при рекурсивном сканировании директорий

**Проблема:** `ftp.nlst()` или `ftp.mlsd()` может зависнуть на больших директориях, особенно если в них есть symlink-циклы или специальные файлы.

**Решение:** Не используйте `nlst()` для обхода директорий. Вместо этого:
- Обходите локальную файловую систему через `os.walk()` (Python) или `Get-ChildItem` (PowerShell)
- Создавайте директории на сервере явно через `ftp.mkd()` при необходимости
- Загружайте файлы через `ftp.storbinary()`

### 3. Загрузка мусорных файлов (node_modules, _ftp_sync)

**Проблема:** При рекурсивной выгрузке можно случайно загрузить `node_modules/`, `.git/`, временные файлы синхронизации.

**Решение:** Используйте `SKIP_DIRS` и `SKIP_FILES` в `deploy_ftp.py`. Убедитесь, что `.gitignore` содержит все ненужные для сервера директории.

### 4. Кэширование статических файлов на сервере

**Проблема:** `.htaccess` настроен на кэширование CSS/JS на 1 год. После обновления файлов на сервере браузер пользователя может продолжать использовать старую версию.

**Решение:** 
- При деплое менять version-параметр в URL (если используется)
- Или временно изменить `ExpiresByType` в `.htaccess`
- Или попросить пользователя сделать `Ctrl+Shift+R`

### 5. Бесконечная рекурсия при обходе директорий

**Проблема:** Если в проекте есть symlink, указывающий на родительскую директорию, `os.walk()` уйдёт в бесконечный цикл → `RecursionError`.

**Решение:** Фильтровать директории в `os.walk()`:
```python
for root, dirs, files in os.walk(local_dir):
    dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
```
