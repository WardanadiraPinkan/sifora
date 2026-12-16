<?php

declare(strict_types=1);

namespace Helpers;

final class CSRFHelper
{
    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return '';
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }
        if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        if (!hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
            return false;
        }
        // Rotasi token setelah berhasil dipakai.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return true;
    }
}
