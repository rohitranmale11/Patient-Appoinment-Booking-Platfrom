<?php

namespace App\Models;

use Core\Database;
use PDO;

class Patient
{
    public static function findByUserId(int $userId): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT p.*, u.email, u.full_name FROM patients p JOIN users u ON u.id = p.user_id WHERE p.user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT p.*, u.email, u.full_name FROM patients p JOIN users u ON u.id = p.user_id WHERE p.id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(int $userId, ?string $dateOfBirth = null, ?string $phone = null, ?string $address = null): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO patients (user_id, date_of_birth, phone, address) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $dateOfBirth, $phone, $address]);
        return (int) $pdo->lastInsertId();
    }

    public static function countAll(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
    }
}
