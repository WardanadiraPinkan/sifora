<?php

declare(strict_types=1);

namespace Core;

abstract class Model
{
    protected \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public static function getDB(): \PDO
    {
        return Database::getInstance();
    }
}
