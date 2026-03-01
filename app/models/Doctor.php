<?php

namespace App\Models;

use Core\Database;
use PDO;

class Doctor
{
    public static function findAllActive(?int $specializationId = null): array
    {
        $pdo = Database::getInstance();
        $sql = 'SELECT d.*, u.full_name, u.email, s.name AS specialization_name
                FROM doctors d
                JOIN users u ON u.id = d.user_id
                LEFT JOIN specializations s ON s.id = d.specialization_id
                WHERE d.status = \'active\'';
        $params = [];
        if ($specializationId !== null) {
            $sql .= ' AND d.specialization_id = ?';
            $params[] = $specializationId;
        }
        $sql .= ' ORDER BY s.name, u.full_name';
        $stmt = $params ? $pdo->prepare($sql) : $pdo->query($sql);
        if ($params) {
            $stmt->execute($params);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findAll(): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT d.*, u.full_name, u.email, s.name AS specialization_name
            FROM doctors d
            JOIN users u ON u.id = d.user_id
            LEFT JOIN specializations s ON s.id = d.specialization_id
            ORDER BY s.name, u.full_name');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT d.*, u.full_name, u.email, s.name AS specialization_name
            FROM doctors d
            JOIN users u ON u.id = d.user_id
            LEFT JOIN specializations s ON s.id = d.specialization_id
            WHERE d.id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findByUserId(int $userId): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT d.*, u.full_name, u.email, s.name AS specialization_name
            FROM doctors d JOIN users u ON u.id = d.user_id
            LEFT JOIN specializations s ON s.id = d.specialization_id
            WHERE d.user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function create(string $email, string $passwordHash, string $fullName, ?int $specializationId = null, ?string $speciality = null, ?string $department = null): int
    {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, \'doctor\')');
            $stmt->execute([$email, $passwordHash, $fullName]);
            $uid = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO doctors (user_id, specialization_id, speciality, department, status) VALUES (?, ?, ?, ?, \'active\')');
            $stmt->execute([$uid, $specializationId, $speciality, $department]);
            $id = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function update(int $id, string $fullName, ?int $specializationId, ?string $speciality, ?string $department, string $status): void
    {
        $pdo = Database::getInstance();
        $doctor = self::findById($id);
        if (!$doctor) {
            throw new \RuntimeException('Doctor not found');
        }
        $pdo->prepare('UPDATE users SET full_name = ?, updated_at = NOW() WHERE id = ?')->execute([$fullName, $doctor['user_id']]);
        $pdo->prepare('UPDATE doctors SET specialization_id = ?, speciality = ?, department = ?, status = ? WHERE id = ?')
            ->execute([$specializationId, $speciality, $department, $status, $id]);
    }

    /** Delete doctor and associated user (no appointments allowed for this doctor or they must be reassigned). */
    public static function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $doctor = self::findById($id);
        if (!$doctor) {
            return false;
        }
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = ?');
            $stmt->execute([$id, \App\Models\Appointment::STATUS_SCHEDULED]);
            if ((int) $stmt->fetchColumn() > 0) {
                $pdo->rollBack();
                return false; // has scheduled appointments
            }
            $pdo->prepare('DELETE FROM doctors WHERE id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$doctor['user_id']]);
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function countActive(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query("SELECT COUNT(*) FROM doctors WHERE status = 'active'")->fetchColumn();
    }
}
