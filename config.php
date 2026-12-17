<?php
/**
 * Конфигурация для локального сервера
 */

// Определяем окружение
define('IS_LOCAL', isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost');

// Базовый URL для локального сервера
define('BASE_URL', IS_LOCAL ? 'http://localhost:8000' : 'https://objektiv-expert.ru');

// Для локального сервера — отключаем некоторые вещи
if (IS_LOCAL) {
    // Отключаем Yandex Metrika (не нужен локально)
    // Можно включить позже, если нужно
}
