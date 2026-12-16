<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class ActivityLog extends Model
{
    public static function record(int $userId, string $activity, string $module, string $description): void
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO activity_logs (user_id, activity, module, description, ip_address, created_at) VALUES (:user_id, :activity, :module, :description, :ip_address, :created_at)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':activity' => $activity,
            ':module' => $module,
            ':description' => $description,
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            ':created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
