<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class DamageReport extends Model
{
    public static function findById(int $id): ?array
    {
        $stmt = self::getDB()->prepare(
            'SELECT d.*, u.name AS reporter_name, u.username AS reporter_username, r.room_code, r.room_name, r.building, r.floor,
                    f.asset_code, f.facility_name
             FROM damage_reports d
             INNER JOIN users u ON u.id = d.reporter_id
             INNER JOIN rooms r ON r.id = d.room_id
             LEFT JOIN facilities f ON f.id = d.facility_id
             WHERE d.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $report = $stmt->fetch();

        return $report === false ? null : $report;
    }

    public static function create(array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO damage_reports (report_code, reporter_id, room_id, facility_id, title, description, severity, photo, status, assigned_admin_id, reported_at, updated_at)
             VALUES (:report_code, :reporter_id, :room_id, :facility_id, :title, :description, :severity, :photo, :status, :assigned_admin_id, :reported_at, :updated_at)'
        );
        $stmt->execute([
            ':report_code' => $data['report_code'],
            ':reporter_id' => (int) $data['reporter_id'],
            ':room_id' => (int) $data['room_id'],
            ':facility_id' => empty($data['facility_id']) ? null : (int) $data['facility_id'],
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':severity' => $data['severity'],
            ':photo' => $data['photo'],
            ':status' => $data['status'],
            ':assigned_admin_id' => empty($data['assigned_admin_id']) ? null : (int) $data['assigned_admin_id'],
            ':reported_at' => $data['reported_at'],
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function updateStatus(int $id, string $newStatus, ?int $userId, string $notes = ''): bool
    {
        $report = self::findById($id);
        if ($report === null) {
            return false;
        }

        $oldStatus = (string) ($report['status'] ?? '');
        $update = self::getDB()->prepare(
            'UPDATE damage_reports SET status = :status, assigned_admin_id = :assigned_admin_id, updated_at = :updated_at WHERE id = :id'
        );
        $update->execute([
            ':status' => $newStatus,
            ':assigned_admin_id' => $report['assigned_admin_id'],
            ':updated_at' => date('Y-m-d H:i:s'),
            ':id' => $id,
        ]);

        $history = self::getDB()->prepare(
            'INSERT INTO damage_histories (damage_report_id, user_id, old_status, new_status, notes, created_at)
             VALUES (:damage_report_id, :user_id, :old_status, :new_status, :notes, :created_at)'
        );
        $history->execute([
            ':damage_report_id' => $id,
            ':user_id' => (int) ($userId ?? 0),
            ':old_status' => $oldStatus,
            ':new_status' => $newStatus,
            ':notes' => $notes,
            ':created_at' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public static function assignAdmin(int $id, ?int $adminId): bool
    {
        $stmt = self::getDB()->prepare('UPDATE damage_reports SET assigned_admin_id = :admin_id WHERE id = :id');
        $result = $stmt->execute([':admin_id' => $adminId, ':id' => $id]);

        return (bool) $result;
    }

    public static function complete(int $id, int $adminId): bool
    {
        $report = self::findById($id);
        if ($report === null) {
            return false;
        }

        $update = self::getDB()->prepare('UPDATE damage_reports SET status = :status, updated_at = :updated_at WHERE id = :id');
        $update->execute([':status' => 'selesai', ':updated_at' => date('Y-m-d H:i:s'), ':id' => $id]);

        // Admin menyatakan laporan selesai -> kondisi fasilitas diperbarui menjadi baik.
        if ($report['facility_id'] !== null) {
            $facilityUpdate = self::getDB()->prepare("UPDATE facilities SET `condition` = 'baik' WHERE id = :id");
            $facilityUpdate->execute([':id' => (int) $report['facility_id']]);
        }

        $history = self::getDB()->prepare(
            'INSERT INTO damage_histories (damage_report_id, user_id, old_status, new_status, notes, created_at)
             VALUES (:damage_report_id, :user_id, :old_status, :new_status, :notes, :created_at)'
        );
        $history->execute([
            ':damage_report_id' => $id,
            ':user_id' => $adminId,
            ':old_status' => (string) ($report['status'] ?? ''),
            ':new_status' => 'selesai',
            ':notes' => 'Laporan selesai ditangani.',
            ':created_at' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public static function findAllForUser(int $userId, array $filters, int $page, int $perPage): array
    {
        $builder = 'SELECT d.*, u.name AS reporter_name, u.username AS reporter_username, r.room_code, r.room_name, r.building, r.floor,
                            f.asset_code, f.facility_name
                     FROM damage_reports d
                     INNER JOIN users u ON u.id = d.reporter_id
                     INNER JOIN rooms r ON r.id = d.room_id
                     LEFT JOIN facilities f ON f.id = d.facility_id
                     WHERE d.reporter_id = :user_id';
        $params = [':user_id' => $userId];
        if (!empty($filters['status'])) {
            $builder .= ' AND d.status = :status';
            $params[':status'] = $filters['status'];
        }

        $builder .= ' ORDER BY d.id DESC';
        $stmt = self::getDB()->prepare($builder);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // total
        $countBuilder = 'SELECT COUNT(*) AS total FROM damage_reports d WHERE d.reporter_id = :user_id';
        $countParams = [':user_id' => $userId];
        if (!empty($filters['status'])) {
            $countBuilder .= ' AND d.status = :status';
            $countParams[':status'] = $filters['status'];
        }
        $countStmt = self::getDB()->prepare($countBuilder);
        $countStmt->execute($countParams);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listBuilder = 'SELECT d.*, u.name AS reporter_name, u.username AS reporter_username, r.room_code, r.room_name, r.building, r.floor,
                               f.asset_code, f.facility_name
                        FROM damage_reports d
                        INNER JOIN users u ON u.id = d.reporter_id
                        INNER JOIN rooms r ON r.id = d.room_id
                        LEFT JOIN facilities f ON f.id = d.facility_id
                        WHERE d.reporter_id = :user_id';
        $listParams = [':user_id' => $userId];
        if (!empty($filters['status'])) {
            $listBuilder .= ' AND d.status = :status';
            $listParams[':status'] = $filters['status'];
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
}
