<?php

declare(strict_types=1);

namespace Middleware;

final class AuthMiddleware
{
    public function handle(?string $role = null): void
    {
        if (!\Helpers\AuthHelper::check()) {
            \Helpers\FlashHelper::set('danger', 'Silakan login terlebih dahulu.');
            header('Location: ' . \base_url('login'));
            exit;
        }
    }
}
