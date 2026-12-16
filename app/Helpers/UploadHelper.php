<?php

declare(strict_types=1);

namespace Helpers;

final class UploadHelper
{
    public static function save(?array $file, string $dir, int $maxMB = 5, array $allowedExt = ['jpg', 'jpeg', 'png', 'gif']): ?string
    {
        if ($file === null || !isset($file['tmp_name']) || !is_array($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return null;
        }
        $mime = (string) @mime_content_type($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            return null;
        }
        if ((int) $file['size'] > ($maxMB * 1024 * 1024)) {
            return null;
        }
        if (!is_dir(UPLOAD_PATH . '/' . $dir)) {
            @mkdir(UPLOAD_PATH . '/' . $dir, 0755, true);
        }
        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        $target = UPLOAD_PATH . '/' . $dir . '/' . $newName;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return null;
        }
        return $dir . '/' . $newName;
    }
}
