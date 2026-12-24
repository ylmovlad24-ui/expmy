<?php
/**
 * Роутер для PHP built-in server
 */

$mimeTypes = [
    '.css'  => 'text/css; charset=utf-8',
    '.js'   => 'text/javascript; charset=utf-8',
    '.html' => 'text/html; charset=utf-8',
    '.json' => 'application/json',
    '.png'  => 'image/png',
    '.jpg'  => 'image/jpeg',
    '.jpeg' => 'image/jpeg',
    '.gif'  => 'image/gif',
    '.svg'  => 'image/svg+xml',
    '.ico'  => 'image/x-icon',
    '.woff' => 'font/woff',
    '.woff2'=> 'font/woff2',
    '.ttf'  => 'font/ttf',
    '.otf'  => 'font/otf',
    '.eot'  => 'application/vnd.ms-fontobject',
    '.xml'  => 'application/xml',
    '.txt'  => 'text/plain',
    '.webp' => 'image/webp',
    '.avif' => 'image/avif',
];

// Получаем URL
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Если это директория — добавляем index.php
$urlTrimmed = rtrim($url, '/');
if ($urlTrimmed !== '' && is_dir(__DIR__ . $urlTrimmed)) {
    $url = $urlTrimmed . '/index.php';
}

// Проверяем расширение
$ext = pathinfo($url, PATHINFO_EXTENSION);

// Если это статический файл с расширением — отдаём как есть
if (!empty($ext) && isset($mimeTypes['.' . $ext])) {
    $filePath = __DIR__ . $url;
    if (file_exists($filePath)) {
        header('Content-Type: ' . $mimeTypes['.' . $ext]);
        readfile($filePath);
        exit;
    }
}

// Редирект privacy.html -> politika/
if ($url === '/privacy.html') {
    header('Location: /politika/', true, 301);
    exit;
}

// Если файл не найден — по умолчанию index.php
if (!file_exists(__DIR__ . $url)) {
    $url = '/index.php';
}

// Для PHP-файлов
if (pathinfo($url, PATHINFO_EXTENSION) === 'php') {
    // SEO-заголовки для поисковых систем и AI-агентов
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Cache-Control: public, max-age=3600'); // 1 час кэш
    
    $_SERVER['SCRIPT_FILENAME'] = __DIR__ . $url;
    $_SERVER['SCRIPT_NAME'] = $url;
    $_SERVER['PHP_SELF'] = $url;
    include __DIR__ . $url;
    exit;
}

// По умолчанию — index.php
include __DIR__ . '/index.php';
