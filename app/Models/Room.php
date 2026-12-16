<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class Room extends Model
{
    public static function findAll(array $filters, int $page, int $perPage): array
    {
        $builder = 'SELECT id, room_code, room_name, building, floor, description, status, created_at, updated_at FROM rooms WHERE 1=1';
        $params = [];
        if (!empty($filters['building'])) {
            $builder .= ' AND building = :building';
            $params[':building'] = $filters['building'];
        }
        if (!empty($filters['floor'])) {
            $builder .= ' AND floor = :floor';
            $params[':floor'] = (int) $filters['floor'];
        }
        if (!empty($filters['status'])) {
            $builder .= ' AND status = :status';
            $params[':status'] = $filters['status'];
        }

        $builder .= ' ORDER BY room_code ASC';
        $stmt = self::getDB()->prepare($builder);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $countBuilder = 'SELECT COUNT(*) AS total FROM rooms WHERE 1=1';
        $countParams = [];
        if (!empty($filters['building'])) {
            $countBuilder .= ' AND building = :building';
            $countParams[':building'] = $filters['building'];
        }
        if (!empty($filters['floor'])) {
            $countBuilder .= ' AND floor = :floor';
            $countParams[':floor'] = (int) $filters['floor'];
        }
        if (!empty($filters['status'])) {
            $countBuilder .= ' AND status = :status';
            $countParams[':status'] = $filters['status'];
        }
        $countStmt = self::getDB()->prepare($countBuilder);
        $countStmt->execute($countParams);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listBuilder = 'SELECT id, room_code, room_name, building, floor, description, status, created_at, updated_at FROM rooms WHERE 1=1';
        $listParams = [];
        if (!empty($filters['building'])) {
            $listBuilder .= ' AND building = :building';
            $listParams[':building'] = $filters['building'];
        }
        if (!empty($filters['floor'])) {
            $listBuilder .= ' AND floor = :floor';
            $listParams[':floor'] = (int) $filters['floor'];
        }
        if (!empty($filters['status'])) {
            $listBuilder .= ' AND status = :status';
            $listParams[':status'] = $filters['status'];
        }
        $listBuilder .= ' ORDER BY room_code ASC LIMIT :limit OFFSET :offset';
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

    public static function findById(int $id): ?array
    {
        $stmt = self::getDB()->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $room = $stmt->fetch();

        return $room === false ? null : $room;
    }

    public static function create(array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO rooms (room_code, room_name, building, floor, description, status) VALUES (:room_code, :room_name, :building, :floor, :description, :status)'
        );
        $stmt->execute([
            ':room_code' => $data['room_code'],
            ':room_name' => $data['room_name'],
            ':building' => $data['building'],
            ':floor' => (int) $data['floor'],
            ':description' => $data['description'],
            ':status' => $data['status'],
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare(
            'UPDATE rooms SET room_code = :room_code, room_name = :room_name, building = :building, floor = :floor, description = :description, status = :status WHERE id = :id'
        );
        $result = $stmt->execute([
            ':id' => $id,
            ':room_code' => $data['room_code'],
            ':room_name' => $data['room_name'],
            ':building' => $data['building'],
            ':floor' => (int) $data['floor'],
            ':description' => $data['description'],
            ':status' => $data['status'],
        ]);

        return (bool) $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare('DELETE FROM rooms WHERE id = :id');
        $result = $stmt->execute([':id' => $id]);

        return (bool) $result;
    }
}
