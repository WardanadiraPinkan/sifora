<?php

declare(strict_types=1);

namespace Core;

final class Router
{
    public static function handle(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = rtrim((string) \app_config('base_url', '/sifora/'), '/');
        if ($base !== '' && $base !== '/' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        if ($uri === '//') {
            $uri = '/';
        }

        $routes = require ROUTES_PATH . '/web.php';

        foreach ($routes as $pattern => $target) {
            $patternClean = rtrim((string) $pattern, '/');
            $regex = '#^';
            $first = true;
            foreach (explode('/', $patternClean) as $segment) {
                if (!$first) {
                    $regex .= '/';
                }
                $first = false;
                if (str_starts_with($segment, ':')) {
                    $name = substr($segment, 1);
                    $regex .= $name === 'path' ? '(?P<path>.+)' : '(?P<' . preg_replace('/[^A-Za-z0-9_]/', '', $name) . '>[^/]+)';
                } else {
                    $regex .= preg_quote($segment, '#');
                }
            }
            $regex .= '/?$#';
            if (preg_match($regex, $uri, $matches) !== 1) {
                continue;
            }
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $_GET[$key] = urldecode($value);
                }
            }

            if (!empty($target['middleware'])) {
                foreach ((array) $target['middleware'] as $middleware) {
                    $parts = explode(':', (string) $middleware);
                    $shortClass = (string) $parts[0];
                    $middlewareClass = '\\Middleware\\' . ($shortClass === 'auth' ? 'AuthMiddleware' : 'RoleMiddleware');
                    if (class_exists($middlewareClass)) {
                        $instance = new $middlewareClass();
                        $instance->handle($parts[1] ?? null);
                    }
                }
            }

            $controllerName = (string) ($target['controller'] ?? '');
            $action = (string) ($target['action'] ?? 'index');
            $shortClass = ucfirst($controllerName);
            $class = '\\Controllers\\' . $shortClass;
            $classFile = APP_PATH . '/Controllers/' . $shortClass . '.php';

            if (is_file($classFile)) {
                require_once $classFile;
                if (class_exists($class)) {
                    $controller = new $class();
                    $method = 'action_' . $action;
                    if (!method_exists($controller, $method)) {
                        $method = 'action_index';
                    }
                    $controller->$method();
                    return;
                }
            }
        }

        http_response_code(404);
        echo '404 - Halaman tidak ditemukan';
    }
}
