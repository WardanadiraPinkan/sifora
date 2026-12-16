<?php

declare(strict_types=1);

namespace Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        $data['user'] = \Helpers\AuthHelper::user();
        $data['flash'] = \Helpers\FlashHelper::get();
        $data['csrf_token'] = static fn (): string => \Helpers\CSRFHelper::token();
        $data['pageTitle'] = (string) ($data['pageTitle'] ?? $data['page_title'] ?? 'Dashboard');
        $data['app_name'] = (string) app_config('app_name', 'Sistem Inventarisasi');

        extract($data, EXTR_OVERWRITE);

        ob_start();
        include APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';
        echo (string) ob_get_clean();
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
