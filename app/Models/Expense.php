<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class Expense extends Model
{
    public static function findAll(array $filters, int $page, int $perPage): array
    {
        $builder = 'SELECT e.*, u.name AS recorded_by_name FROM expenses e INNER JOIN users u ON u.id = e.recorded_by WHERE 1=1';
        $params = [];
        if (!empty($filters['damage_report_id'])) {
            $builder .= ' AND e.damage_report_id = :damage_report_id';
            $params[':damage_report_id'] = (int) $filters['damage_report_id'];
        }
        if (!empty($filters['expense_category'])) {
            $builder .= ' AND e.expense_category = :expense_category';
            $params[':expense_category'] = $filters['expense_category'];
        }
        if (!empty($filters['transaction_date'])) {
            $builder .= ' AND e.transaction_date = :transaction_date';
            $params[':transaction_date'] = $filters['transaction_date'];
        }

        $builder .= ' ORDER BY e.id DESC';
        $stmt = self::getDB()->prepare($builder);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $countBuilder = 'SELECT COUNT(*) AS total FROM expenses e WHERE 1=1';
        $countParams = [];
        if (!empty($filters['damage_report_id'])) {
            $countBuilder .= ' AND e.damage_report_id = :damage_report_id';
            $countParams[':damage_report_id'] = (int) $filters['damage_report_id'];
        }
        if (!empty($filters['expense_category'])) {
            $countBuilder .= ' AND e.expense_category = :expense_category';
            $countParams[':expense_category'] = $filters['expense_category'];
        }
        if (!empty($filters['transaction_date'])) {
            $countBuilder .= ' AND e.transaction_date = :transaction_date';
            $countParams[':transaction_date'] = $filters['transaction_date'];
        }
        $countStmt = self::getDB()->prepare($countBuilder);
        $countStmt->execute($countParams);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listBuilder = 'SELECT e.*, u.name AS recorded_by_name FROM expenses e INNER JOIN users u ON u.id = e.recorded_by WHERE 1=1';
        $listParams = [];
        if (!empty($filters['damage_report_id'])) {
            $listBuilder .= ' AND e.damage_report_id = :damage_report_id';
            $listParams[':damage_report_id'] = (int) $filters['damage_report_id'];
        }
        if (!empty($filters['expense_category'])) {
            $listBuilder .= ' AND e.expense_category = :expense_category';
            $listParams[':expense_category'] = $filters['expense_category'];
        }
        if (!empty($filters['transaction_date'])) {
            $listBuilder .= ' AND e.transaction_date = :transaction_date';
            $listParams[':transaction_date'] = $filters['transaction_date'];
        }
        $listBuilder .= ' ORDER BY e.id DESC LIMIT :limit OFFSET :offset';
        $listStmt = self::getDB()->prepare($listBuilder);
        $listStmt->bindValue(':limit', (int) $perPage, \PDO::PARAM_INT);
        $listStmt->bindValue(':offset', (int) $offset, \PDO::PARAM_INT);
        foreach ($listParams as $key => $value) {
            $listStmt->bindValue($key, $value);
        }
        $listStmt->execute();
        $items = $listStmt->fetchAll();

        $totalAmountStmt = self::getDB()->query('SELECT COALESCE(SUM(total_amount), 0) AS total FROM expenses');
        $totalAmount = (float) ($totalAmountStmt->fetch()['total'] ?? 0);

        return ['items' => $items, 'total' => $total, 'total_amount' => $totalAmount, 'page' => $page, 'per_page' => $perPage];
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::getDB()->prepare('SELECT e.*, u.name AS recorded_by_name FROM expenses e INNER JOIN users u ON u.id = e.recorded_by WHERE e.id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $expense = $stmt->fetch();

        return $expense === false ? null : $expense;
    }

    public static function create(array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO expenses (transaction_code, damage_report_id, transaction_date, expense_category, vendor, total_amount, description, proof_file, recorded_by, created_at, updated_at)
             VALUES (:transaction_code, :damage_report_id, :transaction_date, :expense_category, :vendor, :total_amount, :description, :proof_file, :recorded_by, :created_at, :updated_at)'
        );
        $stmt->execute([
            ':transaction_code' => $data['transaction_code'],
            ':damage_report_id' => empty($data['damage_report_id']) ? null : (int) $data['damage_report_id'],
            ':transaction_date' => $data['transaction_date'],
            ':expense_category' => $data['expense_category'],
            ':vendor' => $data['vendor'],
            ':total_amount' => (float) $data['total_amount'],
            ':description' => $data['description'],
            ':proof_file' => $data['proof_file'],
            ':recorded_by' => (int) $data['recorded_by'],
            ':created_at' => date('Y-m-d H:i:s'),
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare(
            'UPDATE expenses SET transaction_code = :transaction_code, damage_report_id = :damage_report_id, transaction_date = :transaction_date, expense_category = :expense_category, vendor = :vendor, total_amount = :total_amount, description = :description, proof_file = :proof_file, recorded_by = :recorded_by, updated_at = :updated_at WHERE id = :id'
        );
        $result = $stmt->execute([
            ':id' => $id,
            ':transaction_code' => $data['transaction_code'],
            ':damage_report_id' => empty($data['damage_report_id']) ? null : (int) $data['damage_report_id'],
            ':transaction_date' => $data['transaction_date'],
            ':expense_category' => $data['expense_category'],
            ':vendor' => $data['vendor'],
            ':total_amount' => (float) $data['total_amount'],
            ':description' => $data['description'],
            ':proof_file' => $data['proof_file'],
            ':recorded_by' => (int) $data['recorded_by'],
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);

        return (bool) $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare('DELETE FROM expenses WHERE id = :id');
        $result = $stmt->execute([':id' => $id]);

        return (bool) $result;
    }

    public static function countTotal(): float
    {
        $stmt = self::getDB()->query('SELECT COALESCE(SUM(total_amount), 0) AS total FROM expenses');
        $row = $stmt->fetch();

        return (float) ($row['total'] ?? 0);
    }
}
