<?php

declare(strict_types=1);

namespace Helpers;

final class FlashHelper
{
    public static function set(string $type, string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }
        $flash = isset($_SESSION['flash']) && is_array($_SESSION['flash']) ? $_SESSION['flash'] : [];
        $flash[] = ['type' => $type, 'message' => $message];
        $_SESSION['flash'] = $flash;
    }

    public static function get(): array
    {
        $flash = isset($_SESSION['flash']) && is_array($_SESSION['flash']) ? $_SESSION['flash'] : [];
        unset($_SESSION['flash']);
        return is_array($flash) ? $flash : [];
    }
}
