<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

final class User extends Model
{
    public static function findByUsername(string $username): ?array
    {
        $stmt = self::getDB()->prepare(
            'SELECT id, name, username, email, password, role, status, created_at, updated_at
             FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = self::getDB()->prepare(
            'SELECT id, name, username, email, password, role, status, created_at, updated_at
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::getDB()->prepare(
            'SELECT id, name, username, email, password, role, status, created_at, updated_at
             FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public static function create(array $data): int
    {
        $stmt = self::getDB()->prepare(
            'INSERT INTO users (name, username, email, password, role, status)
             VALUES (:name, :username, :email, :password, :role, :status)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':role' => $data['role'],
            ':status' => $data['status'],
        ]);

        return (int) self::getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare(
            'UPDATE users SET name = :name, username = :username, email = :email, password = :password, role = :role, status = :status
             WHERE id = :id'
        );
        $result = $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':role' => $data['role'],
            ':status' => $data['status'],
        ]);

        return (bool) $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare('DELETE FROM users WHERE id = :id');
        $result = $stmt->execute([':id' => $id]);

        return (bool) $result;
    }

    public static function count(): int
    {
        $stmt = self::getDB()->query('SELECT COUNT(*) AS total FROM users');
        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public static function list(array $filters, int $page, int $perPage): array
    {
        $where = 'WHERE 1=1';
        $params = [];
        if (!empty($filters['role'])) {
            $where .= ' AND role = :role_filter';
            $params[':role_filter'] = $filters['role'];
        }
        if (!empty($filters['status'])) {
            $where .= ' AND status = :status_filter';
            $params[':status_filter'] = $filters['status'];
        }

        $countStmt = self::getDB()->prepare('SELECT COUNT(*) AS total FROM users ' . $where);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetch()['total'];

        $offset = ($page - 1) * $perPage;
        $listStmt = self::getDB()->prepare(
            'SELECT id, name, username, email, password, role, status, created_at, updated_at
             FROM users ' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset'
        );
        $listStmt->bindValue(':limit', (int) $perPage, \PDO::PARAM_INT);
        $listStmt->bindValue(':offset', (int) $offset, \PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $listStmt->bindValue($key, $value);
        }
        $listStmt->execute();
        $items = $listStmt->fetchAll();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }
}
