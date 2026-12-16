<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class ExpenseItem extends Model
{
    public static function findAllByExpense(int $expenseId): array
    {
        $stmt = self::getDB()->prepare('SELECT * FROM expense_items WHERE expense_id = :expense_id ORDER BY id ASC');
        $stmt->execute([':expense_id' => $expenseId]);
        return $stmt->fetchAll();
    }

    public static function create(int $expenseId, array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO expense_items (expense_id, item_name, quantity, unit_price, subtotal) VALUES (:expense_id, :item_name, :quantity, :unit_price, :subtotal)'
        );
        $stmt->execute([
            ':expense_id' => $expenseId,
            ':item_name' => $data['item_name'],
            ':quantity' => (int) $data['quantity'],
            ':unit_price' => (float) $data['unit_price'],
            ':subtotal' => (float) $data['quantity'] * (float) $data['unit_price'],
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare('UPDATE expense_items SET item_name = :item_name, quantity = :quantity, unit_price = :unit_price, subtotal = :subtotal WHERE id = :id');
        $result = $stmt->execute([
            ':id' => $id,
            ':item_name' => $data['item_name'],
            ':quantity' => (int) $data['quantity'],
            ':unit_price' => (float) $data['unit_price'],
            ':subtotal' => (float) $data['quantity'] * (float) $data['unit_price'],
        ]);

        return (bool) $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare('DELETE FROM expense_items WHERE id = :id');
        $result = $stmt->execute([':id' => $id]);

        return (bool) $result;
    }
}
