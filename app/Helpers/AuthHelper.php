<?php

declare(strict_types=1);

namespace Helpers;

final class AuthHelper
{
    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return null;
        }
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            return null;
        }
        return [
            'id' => (int) ($user['id'] ?? 0),
            'name' => (string) ($user['name'] ?? ''),
            'username' => (string) ($user['username'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'role' => (string) ($user['role'] ?? 'dosen'),
            'status' => (string) ($user['status'] ?? 'aktif'),
        ];
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && $user['role'] === 'admin';
    }

    public static function id(): int
    {
        $user = self::user();
        return $user !== null ? $user['id'] : 0;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            \Helpers\FlashHelper::set('danger', 'Silakan login terlebih dahulu.');
            header('Location: ' . \base_url('login'));
            exit;
        }
    }

    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
        }
        session_destroy();
        header('Location: ' . \base_url('login'));
        exit;
    }
}
