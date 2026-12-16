<?php

declare(strict_types=1);

namespace Middleware;

final class RoleMiddleware
{
    public function handle(?string $role): void
    {
        (new AuthMiddleware())->handle();

        $user = \Helpers\AuthHelper::user();
        if ($role === null || ($user['role'] ?? '') === $role) {
            return;
        }

        http_response_code(403);
        echo '403 - Anda tidak memiliki akses ke halaman ini.';
        exit;
    }
}
