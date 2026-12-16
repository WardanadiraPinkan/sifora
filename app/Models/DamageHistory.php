<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class DamageHistory extends Model
{
    public static function findByReportId(int $reportId): array
    {
        $stmt = self::getDB()->prepare(
            'SELECT h.*, u.name AS user_name, u.username AS user_username
             FROM damage_histories h
             INNER JOIN users u ON u.id = h.user_id
             WHERE h.damage_report_id = :damage_report_id
             ORDER BY h.id ASC'
        );
        $stmt->execute([':damage_report_id' => $reportId]);
        $histories = $stmt->fetchAll();

        return $histories;
    }

    public static function create(int $damageReportId, int $userId, string $oldStatus, string $newStatus, string $notes): bool
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO damage_histories (damage_report_id, user_id, old_status, new_status, notes, created_at)
             VALUES (:damage_report_id, :user_id, :old_status, :new_status, :notes, :created_at)'
        );
        $result = $stmt->execute([
            ':damage_report_id' => $damageReportId,
            ':user_id' => $userId,
            ':old_status' => $oldStatus,
            ':new_status' => $newStatus,
            ':notes' => $notes,
            ':created_at' => date('Y-m-d H:i:s'),
        ]);

        return (bool) $result;
    }
}
