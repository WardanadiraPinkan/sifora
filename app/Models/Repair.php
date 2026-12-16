<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class Repair extends Model
{
    public static function findAllForMonitoring(array $filters, int $page, int $perPage): array
    {
        $builder = 'SELECT d.id, d.report_code, d.title, d.description, d.severity, d.status, d.reported_at, d.updated_at,
                           u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name, f.`condition`,
                           d.assigned_admin_id
                    FROM damage_reports d
                    INNER JOIN users u ON u.id = d.reporter_id
                    INNER JOIN rooms r ON r.id = d.room_id
                    LEFT JOIN facilities f ON f.id = d.facility_id
                    WHERE 1=1';
        $params = [];
        if (!empty($filters['status'])) {
            $builder .= ' AND d.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['admin_id'])) {
            $builder .= ' AND d.assigned_admin_id = :admin_id';
            $params[':admin_id'] = (int) $filters['admin_id'];
        }

        $builder .= ' ORDER BY d.id DESC';
        $stmt = self::getDB()->prepare($builder);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $countBuilder = 'SELECT COUNT(*) AS total FROM damage_reports d WHERE 1=1';
        $countParams = [];
        if (!empty($filters['status'])) {
            $countBuilder .= ' AND d.status = :status';
            $countParams[':status'] = $filters['status'];
        }
        if (!empty($filters['admin_id'])) {
            $countBuilder .= ' AND d.assigned_admin_id = :admin_id';
            $countParams[':admin_id'] = (int) $filters['admin_id'];
        }
        $countStmt = self::getDB()->prepare($countBuilder);
        $countStmt->execute($countParams);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listBuilder = 'SELECT d.id, d.report_code, d.title, d.description, d.severity, d.status, d.reported_at, d.updated_at,
                               u.name AS reporter_name, r.room_code, r.room_name, f.asset_code, f.facility_name, f.`condition`,
                               d.assigned_admin_id
                        FROM damage_reports d
                        INNER JOIN users u ON u.id = d.reporter_id
                        INNER JOIN rooms r ON r.id = d.room_id
                        LEFT JOIN facilities f ON f.id = d.facility_id
                        WHERE 1=1';
        $listParams = [];
        if (!empty($filters['status'])) {
            $listBuilder .= ' AND d.status = :status';
            $listParams[':status'] = $filters['status'];
        }
        if (!empty($filters['admin_id'])) {
            $listBuilder .= ' AND d.assigned_admin_id = :admin_id';
            $listParams[':admin_id'] = (int) $filters['admin_id'];
        }
        $listBuilder .= ' ORDER BY d.id DESC LIMIT :limit OFFSET :offset';
        $listStmt = self::getDB()->prepare($listBuilder);
        $listStmt->bindValue(':limit', (int) $perPage, \PDO::PARAM_INT);
        $listStmt->bindValue(':offset', (int) $offset, \PDO::PARAM_INT);
        foreach ($listParams as $key => $value) {
            $listStmt->bindValue($key, $value);
        }
        $listStmt->execute();
        $items = $listStmt->fetchAll();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    public static function addAction(int $damageReportId, int $userId, string $actionDescription, ?string $startDate, ?string $completionDate): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO repair_actions (damage_report_id, user_id, action_description, start_date, completion_date, created_at)
             VALUES (:damage_report_id, :user_id, :action_description, :start_date, :completion_date, :created_at)'
        );
        $stmt->execute([
            ':damage_report_id' => $damageReportId,
            ':user_id' => $userId,
            ':action_description' => $actionDescription,
            ':start_date' => $startDate,
            ':completion_date' => $completionDate,
            ':created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function actionsByReport(int $damageReportId): array
    {
        $stmt = self::getDB()->prepare('SELECT * FROM repair_actions WHERE damage_report_id = :damage_report_id ORDER BY id DESC');
        $stmt->execute([':damage_report_id' => $damageReportId]);
        return $stmt->fetchAll();
    }
}
