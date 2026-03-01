<?php

namespace Core;

use PDO;

class Database
{
    private static ?PDO $instance = null;
    private static array $config = [];

    public static function config(array $config): void
    {
        self::$config = $config;
    }

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                self::$config['host'] ?? 'localhost',
                self::$config['port'] ?? 3306,
                self::$config['database'] ?? '',
                self::$config['charset'] ?? 'utf8mb4'
            );
            self::$instance = new PDO(
                $dsn,
                self::$config['username'] ?? '',
                self::$config['password'] ?? '',
                self::$config['options'] ?? []
            );
        }
        return self::$instance;
    }

    public static function disconnect(): void
    {
        self::$instance = null;
    }
}
