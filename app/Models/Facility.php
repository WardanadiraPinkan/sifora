<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class Facility extends Model
{
    public static function findAll(array $filters, int $page, int $perPage): array
    {
        $builder = 'SELECT f.id, f.room_id, f.asset_code, f.facility_name, f.category, f.brand, f.model, f.serial_number, f.quantity, f.purchase_date, f.purchase_price, f.`condition`, f.photo, f.description, r.room_code, r.room_name
                     FROM facilities f
                     INNER JOIN rooms r ON r.id = f.room_id
                     WHERE 1=1';
        $params = [];
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $builder .= ' AND (f.facility_name LIKE :s1 OR f.asset_code LIKE :s2 OR f.brand LIKE :s3 OR f.model LIKE :s4)';
            $params[':s1'] = $sv;
            $params[':s2'] = $sv;
            $params[':s3'] = $sv;
            $params[':s4'] = $sv;
        }
        if (!empty($filters['room_id'])) {
            $builder .= ' AND f.room_id = :room_id';
            $params[':room_id'] = (int) $filters['room_id'];
        }
        if (!empty($filters['condition'])) {
            $builder .= ' AND f.`condition` = :condition';
            $params[':condition'] = $filters['condition'];
        }

        $builder .= ' ORDER BY f.asset_code ASC';
        $stmt = self::getDB()->prepare($builder);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $countBuilder = 'SELECT COUNT(*) AS total FROM facilities f INNER JOIN rooms r ON r.id = f.room_id WHERE 1=1';
        $countParams = [];
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $countBuilder .= ' AND (f.facility_name LIKE :s1 OR f.asset_code LIKE :s2 OR f.brand LIKE :s3 OR f.model LIKE :s4)';
            $countParams[':s1'] = $sv;
            $countParams[':s2'] = $sv;
            $countParams[':s3'] = $sv;
            $countParams[':s4'] = $sv;
        }
        if (!empty($filters['room_id'])) {
            $countBuilder .= ' AND f.room_id = :room_id';
            $countParams[':room_id'] = (int) $filters['room_id'];
        }
        if (!empty($filters['condition'])) {
            $countBuilder .= ' AND f.`condition` = :condition';
            $countParams[':condition'] = $filters['condition'];
        }
        $countStmt = self::getDB()->prepare($countBuilder);
        $countStmt->execute($countParams);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listBuilder = 'SELECT f.id, f.room_id, f.asset_code, f.facility_name, f.category, f.brand, f.model, f.serial_number, f.quantity, f.purchase_date, f.purchase_price, f.`condition`, f.photo, f.description, r.room_code, r.room_name
                         FROM facilities f
                         INNER JOIN rooms r ON r.id = f.room_id
                         WHERE 1=1';
        $listParams = [];
        if (!empty($filters['search'])) {
            $sv = '%' . $filters['search'] . '%';
            $listBuilder .= ' AND (f.facility_name LIKE :s1 OR f.asset_code LIKE :s2 OR f.brand LIKE :s3 OR f.model LIKE :s4)';
            $listParams[':s1'] = $sv;
            $listParams[':s2'] = $sv;
            $listParams[':s3'] = $sv;
            $listParams[':s4'] = $sv;
        }
        if (!empty($filters['room_id'])) {
            $listBuilder .= ' AND f.room_id = :room_id';
            $listParams[':room_id'] = (int) $filters['room_id'];
        }
        if (!empty($filters['condition'])) {
            $listBuilder .= ' AND f.`condition` = :condition';
            $listParams[':condition'] = $filters['condition'];
        }
        $listBuilder .= ' ORDER BY f.asset_code ASC LIMIT :limit OFFSET :offset';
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
        $stmt = self::getDB()->prepare('SELECT * FROM facilities WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $facility = $stmt->fetch();

        return $facility === false ? null : $facility;
    }

    public static function create(array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO facilities (room_id, asset_code, facility_name, category, brand, model, serial_number, quantity, purchase_date, purchase_price, `condition`, photo, description)
             VALUES (:room_id, :asset_code, :facility_name, :category, :brand, :model, :serial_number, :quantity, :purchase_date, :purchase_price, :condition, :photo, :description)'
        );
        $stmt->execute([
            ':room_id' => (int) $data['room_id'],
            ':asset_code' => $data['asset_code'],
            ':facility_name' => $data['facility_name'],
            ':category' => $data['category'],
            ':brand' => $data['brand'],
            ':model' => $data['model'],
            ':serial_number' => $data['serial_number'],
            ':quantity' => (int) $data['quantity'],
            ':purchase_date' => $data['purchase_date'],
            ':purchase_price' => (float) $data['purchase_price'],
            ':condition' => $data['condition'],
            ':photo' => $data['photo'],
            ':description' => $data['description'],
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare(
            'UPDATE facilities SET room_id = :room_id, asset_code = :asset_code, facility_name = :facility_name, category = :category, brand = :brand, model = :model, serial_number = :serial_number, quantity = :quantity, purchase_date = :purchase_date, purchase_price = :purchase_price, `condition` = :condition, photo = :photo, description = :description WHERE id = :id'
        );
        $result = $stmt->execute([
            ':id' => $id,
            ':room_id' => (int) $data['room_id'],
            ':asset_code' => $data['asset_code'],
            ':facility_name' => $data['facility_name'],
            ':category' => $data['category'],
            ':brand' => $data['brand'],
            ':model' => $data['model'],
            ':serial_number' => $data['serial_number'],
            ':quantity' => (int) $data['quantity'],
            ':purchase_date' => $data['purchase_date'],
            ':purchase_price' => (float) $data['purchase_price'],
            ':condition' => $data['condition'],
            ':photo' => $data['photo'],
            ':description' => $data['description'],
        ]);

        return (bool) $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare('DELETE FROM facilities WHERE id = :id');
        $result = $stmt->execute([':id' => $id]);

        return (bool) $result;
    }

    public static function countByCondition(): array
    {
        $stmt = self::getDB()->query('SELECT `condition`, COUNT(*) AS total FROM facilities GROUP BY `condition`');
        $rows = $stmt->fetchAll();

        $result = [
            'baik' => 0,
            'rusak_ringan' => 0,
            'rusak_berat' => 0,
            'perbaikan' => 0,
        ];
        foreach ($rows as $row) {
            $result[$row['condition']] = (int) $row['total'];
        }

        return $result;
    }
}
