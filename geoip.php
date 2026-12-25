<?php
/**
 * GeoIP-детектор по IP-адресу
 * Определяет регион пользователя и возвращает город для Алтайского края.
 * Для других регионов — возвращает null (удалённые услуги доступны).
 */

class GeoIPDetector
{
    // Список городов Алтайского края
    const ALTAY_CITIES = [
        'Барнаул'     => ['lat' => 53.3547, 'lon' => 83.7698, 'population' => 638508],
        'Бийск'       => ['lat' => 52.5394, 'lon' => 85.2203, 'population' => 187051],
        'Новоалтайск' => ['lat' => 53.3722, 'lon' => 83.9669, 'population' => 63336],
        'Рубцовск'    => ['lat' => 52.4953, 'lon' => 76.9319, 'population' => 155708],
        'Камень-на-Оби' => ['lat' => 54.0833, 'lon' => 78.8500, 'population' => 15565],
        'Заринск'     => ['lat' => 52.9914, 'lon' => 81.8606, 'population' => 41171],
        'Волчиха'     => ['lat' => 52.8167, 'lon' => 80.9333, 'population' => 7738],
        'Славгород'   => ['lat' => 53.7039, 'lon' => 77.8317, 'population' => 21663],
    ];

    /**
     * Получить IP-адрес клиента
     */
    public static function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',    // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ips = explode(',', $_SERVER[$header]);
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * HTTP GET запрос
     */
    private static function httpGet(string $url, int $timeout = 3): string|false
    {
        if (!function_exists('curl_init')) {
            // Fallback: file_get_contents
            $context = stream_context_create([
                'http' => [
                    'timeout' => $timeout,
                    'ignore_errors' => true,
                ],
            ]);
            return @file_get_contents($url, false, $context);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    /**
     * Определить город по IP
     * Использует бесплатный API ipapi.co (бесплатно без ключа, до 1000 запросов/день)
     */
    public static function detectCity(?string $ip = null): ?string
    {
        $ip = $ip ?? self::getClientIp();

        // Кэш в сессии
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $cacheKey = 'geoip_city';
        if (!empty($_SESSION[$cacheKey])) {
            return $_SESSION[$cacheKey];
        }

        $city = self::fetchCityFromApi($ip);

        // Сохраняем в сессию на 24 часа
        if ($city !== null) {
            $_SESSION[$cacheKey] = $city;
        }

        return $city;
    }

    /**
     * Запрос к API для определения города
     */
    private static function fetchCityFromApi(string $ip): ?string
    {
        // Пробуем ipapi.co (без ключа, 1000 запросов/день)
        $url = sprintf(
            'https://ipapi.co/%s/json/',
            $ip
        );

        $response = self::httpGet($url, 3);

        if ($response === false) {
            // Fallback: определяем по региону через PHP
            return self::fallbackDetection();
        }

        $data = json_decode($response, true);

        if (!$data || isset($data['error'])) {
            return self::fallbackDetection();
        }

        $region = $data['region'] ?? '';
        $cityFromApi = $data['city'] ?? '';

        // Проверяем, что регион — Алтайский край
        if (stripos($region, 'Altai') !== false || stripos($region, 'Алтай') !== false) {
            // Приводим название города к нужному формату
            return self::matchAltayCity($cityFromApi, $data);
        }

        // Если не Алтайский край — возвращаем null (удалённые услуги)
        return null;
    }

    /**
     * Сопоставить город API с нашим списком городов Алтайского края
     */
    private static function matchAltayCity(string $cityFromApi, array $data): ?string
    {
        $cityLower = mb_strtolower(trim($cityFromApi));

        // Точное совпадение
        foreach (self::ALTAY_CITIES as $cityName => $info) {
            if (mb_strtolower($cityName) === $cityLower) {
                return $cityName;
            }
        }

        // Частичное совпадение
        foreach (self::ALTAY_CITIES as $cityName => $info) {
            if (strpos($cityLower, mb_strtolower($cityName)) !== false ||
                strpos(mb_strtolower($cityName), $cityLower) !== false) {
                return $cityName;
            }
        }

        // Если API вернул координаты и они в Алтайском крае
        if (!empty($data['latitude']) && !empty($data['longitude'])) {
            $matched = self::findNearestCity(
                (float)$data['latitude'],
                (float)$data['longitude']
            );
            if ($matched) {
                return $matched;
            }
        }

        // Если регион Алтайский, но город не наш — всё равно возвращаем
        // (клиент из Алтайского края, но не из наших 8 городов)
        return 'altay'; // маркер: Алтайский край, но не конкретный город
    }

    /**
     * Найти ближайший город по координатам
     */
    private static function findNearestCity(float $lat, float $lon): ?string
    {
        $minDistance = PHP_INT_MAX;
        $nearest = null;

        foreach (self::ALTAY_CITIES as $cityName => $info) {
            $distance = self::haversineDistance($lat, $lon, $info['lat'], $info['lon']);
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearest = $cityName;
            }
        }

        // Если расстояние > 150 км — не считаем, что это наш город
        if ($minDistance > 150) {
            return null;
        }

        return $nearest;
    }

    /**
     * Расстояние между двумя точками (формула гаверсинуса) в км
     */
    private static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    /**
     * Fallback: определяем регион по PHP (только для внутренних запросов)
     */
    private static function fallbackDetection(): ?string
    {
        // Если есть HTTP_X_GEOIP_REGION в заголовках (внутренний сервер)
        if (!empty($_SERVER['HTTP_X_GEOIP_REGION'])) {
            $region = mb_strtolower(trim($_SERVER['HTTP_X_GEOIP_REGION']));
            if (strpos($region, 'altai') !== false || strpos($region, 'алтай') !== false) {
                return 'Барнаул'; // по умолчанию
            }
        }

        return null;
    }

    /**
     * Проверить, что город — Барнаул
     */
    public static function isBarnaul(?string $city = null): bool
    {
        $city = $city ?? self::detectCity();
        return $city === 'Барнаул';
    }

    /**
     * Проверить, что город НЕ Барнаул (удалённые услуги)
     */
    public static function isRemote(?string $city = null): bool
    {
        $city = $city ?? self::detectCity();
        return $city !== null && $city !== 'Барнаул';
    }

    /**
     * Получить HTML-блок с информацией о городе (для вставки на страницу)
     */
    public static function getCityBanner(?string $city = null): string
    {
        $city = $city ?? self::detectCity();

        if ($city === null) {
            // Не определили — показываем стандартный Барнаул
            return '';
        }

        if ($city === 'altay') {
            // Алтайский край, но не конкретный город
            return '<div class="geoip-banner" data-geoip="altay">' .
                  '<span class="geoip-banner__icon">📍</span>' .
                  '<span class="geoip-banner__text">Для жителей Алтайского края доступно удалённое заключение эксперта</span>' .
                  '</div>';
        }

        if (self::isBarnaul($city)) {
            return ''; // Барнаул — стандартный контент, баннер не нужен
        }

        // Конкретный город
        return '<div class="geoip-banner" data-geoip="' . htmlspecialchars($city) . '">' .
              '<span class="geoip-banner__icon">📍</span>' .
              '<span class="geoip-banner__text">Город: ' . htmlspecialchars($city) . '. Доступно удалённое заключение эксперта</span>' .
              '</div>';
    }
}
