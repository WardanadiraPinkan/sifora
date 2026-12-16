<?php

declare(strict_types=1);

namespace Core;

final class Database
{
    private static ? \PDO $instance = null;

    private function __construct()
    {
    }

    public static function getInstance(): \PDO
    {
        if (self::$instance instanceof \PDO) {
            return self::$instance;
        }

        $config = require CONFIG_PATH . '/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            (string) $config['host'],
            (int) $config['port'],
            (string) $config['dbname'],
            (string) $config['charset']
        );

        $pdo = new \PDO($dsn, (string) $config['username'], (string) $config['password'], [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        self::$instance = $pdo;

        return self::$instance;
    }
}
