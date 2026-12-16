<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;

final class StorageController extends Controller
{
    public function action_index(): void
    {
        $path = (string) ($_GET['path'] ?? '');
        $allowedPrefixes = ['facilities/', 'damage-reports/', 'expenses/'];
        $allowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if (strpos($path, $prefix) === 0) {
                $allowed = true;
                break;
            }
        }
        if (!$allowed) {
            http_response_code(403);
            exit;
        }
        $clean = ltrim($path, '/');
        $file = \UPLOAD_PATH . '/' . $clean;
        if ($clean === '' || !is_file($file)) {
            http_response_code(404);
            exit;
        }
        $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowedExts, true)) {
            http_response_code(403);
            exit;
        }
        $mime = 'image/jpeg';
        if ($ext === 'png') { $mime = 'image/png'; }
        if ($ext === 'gif') { $mime = 'image/gif'; }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}
