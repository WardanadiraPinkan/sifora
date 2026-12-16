<?php

declare(strict_types=1);

define('BASE_PATH', dirname(dirname(__DIR__)));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('ROUTES_PATH', BASE_PATH . '/routes');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');
define('ASSET_PATH', PUBLIC_PATH . '/assets');

$appConfig = require CONFIG_PATH . '/app.php';
if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim((string) ($appConfig['base_url'] ?? '/sifora/'), '/'));
}
if (!defined('APP_NAME')) {
    define('APP_NAME', (string) ($appConfig['app_name'] ?? 'Sistem Inventarisasi dan Pengelolaan Perbaikan Fasilitas'));
}

/**
 * Register autoload sederhana untuk kelas namespaced aplikasi.
 */
spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'App\\' => APP_PATH . '/',
        'Core\\' => APP_PATH . '/Core/',
        'Controllers\\' => APP_PATH . '/Controllers/',
        'Models\\' => APP_PATH . '/Models/',
        'Middleware\\' => APP_PATH . '/Middleware/',
        'Helpers\\' => APP_PATH . '/Helpers/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (strpos($class, $prefix) === 0) {
            $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
            $file = $baseDir . $relative . '.php';
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }
});

function app_config(?string $key = null, mixed $default = null): mixed
{
    $config = require CONFIG_PATH . '/app.php';
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? $default;
}

function db_config(?string $key = null, mixed $default = null): mixed
{
    $config = require CONFIG_PATH . '/database.php';
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? $default;
}

function base_url(?string $path = null): string
{
    $base = BASE_URL;
    if ($path === null || $path === '') {
        return $base;
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function e(mixed $value = null): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
