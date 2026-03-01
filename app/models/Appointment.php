<?php

namespace App\Models;

use Core\Database;
use PDO;

class Appointment
{
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_NO_SHOW = 'no_show';

    public static function create(int $patientId, int $doctorId, string $appointmentAt, ?string $reason = null): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO appointments (patient_id, doctor_id, appointment_at, reason, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$patientId, $doctorId, $appointmentAt, $reason, self::STATUS_SCHEDULED]);
        return (int) $pdo->lastInsertId();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT a.*,
                   pd.full_name AS patient_name, pd.email AS patient_email,
                   dd.full_name AS doctor_name, d.speciality AS doctor_speciality
            FROM appointments a
            JOIN patients p ON p.id = a.patient_id
            JOIN users pd ON pd.id = p.user_id
            JOIN doctors d ON d.id = a.doctor_id
            JOIN users dd ON dd.id = d.user_id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByPatient(int $patientId, bool $upcomingOnly = false): array
    {
        $pdo = Database::getInstance();
        $sql = "
            SELECT a.*, u.full_name AS doctor_name, d.speciality AS doctor_speciality
            FROM appointments a
            JOIN doctors dr ON dr.id = a.doctor_id
            JOIN users u ON u.id = dr.user_id
            JOIN doctors d ON d.id = a.doctor_id
            WHERE a.patient_id = ?
        ";
        if ($upcomingOnly) {
            $sql .= " AND a.appointment_at >= NOW() AND a.status = 'scheduled'";
        }
        $sql .= " ORDER BY a.appointment_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public static function findByDoctor(int $doctorId, ?string $from = null, ?string $to = null): array
    {
        $pdo = Database::getInstance();
        $sql = "
            SELECT a.*, u.full_name AS patient_name
            FROM appointments a
            JOIN patients p ON p.id = a.patient_id
            JOIN users u ON u.id = p.user_id
            WHERE a.doctor_id = ?
        ";
        $params = [$doctorId];
        if ($from) {
            $sql .= " AND a.appointment_at >= ?";
            $params[] = $from;
        }
        if ($to) {
            $sql .= " AND a.appointment_at <= ?";
            $params[] = $to;
        }
        $sql .= " ORDER BY a.appointment_at ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getAllFiltered(?int $doctorId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $status = null): array
    {
        $pdo = Database::getInstance();
        $sql = "
            SELECT a.*,
                   pd.full_name AS patient_name,
                   dd.full_name AS doctor_name, d.speciality AS doctor_speciality
            FROM appointments a
            JOIN patients p ON p.id = a.patient_id
            JOIN users pd ON pd.id = p.user_id
            JOIN doctors d ON d.id = a.doctor_id
            JOIN users dd ON dd.id = d.user_id
            WHERE 1=1
        ";
        $params = [];
        if ($doctorId !== null) {
            $sql .= " AND a.doctor_id = ?";
            $params[] = $doctorId;
        }
        if ($dateFrom) {
            $sql .= " AND a.appointment_at >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND a.appointment_at <= ?";
            $params[] = $dateTo;
        }
        if ($status !== null && $status !== '') {
            $sql .= " AND a.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY a.appointment_at DESC";
        if ($params) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }
        return $pdo->query($sql)->fetchAll();
    }

    public static function getRecent(int $limit = 20): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT a.*, pd.full_name AS patient_name, dd.full_name AS doctor_name
            FROM appointments a
            JOIN patients p ON p.id = a.patient_id
            JOIN users pd ON pd.id = p.user_id
            JOIN doctors d ON d.id = a.doctor_id
            JOIN users dd ON dd.id = d.user_id
            ORDER BY a.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public static function countScheduledFrom(string $dateFrom, string $dateTo): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE status = 'scheduled' AND appointment_at >= ? AND appointment_at <= ?");
        $stmt->execute([$dateFrom, $dateTo]);
        return (int) $stmt->fetchColumn();
    }

    public static function countMonth(): int
    {
        $from = date('Y-m-01 00:00:00');
        $to = date('Y-m-t 23:59:59');
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_at >= ? AND appointment_at <= ?");
        $stmt->execute([$from, $to]);
        return (int) $stmt->fetchColumn();
    }

    public static function updateStatus(int $id, string $status): void
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function getBookedSlots(int $doctorId, string $date): array
    {
        $pdo = Database::getInstance();
        $start = $date . ' 00:00:00';
        $end = $date . ' 23:59:59';
        $stmt = $pdo->prepare("SELECT appointment_at FROM appointments WHERE doctor_id = ? AND appointment_at >= ? AND appointment_at <= ? AND status = 'scheduled'");
        $stmt->execute([$doctorId, $start, $end]);
        return array_column($stmt->fetchAll(), 'appointment_at');
    }

    public static function isSlotFree(int $doctorId, string $datetime): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT 1 FROM appointments WHERE doctor_id = ? AND appointment_at = ? AND status = 'scheduled' LIMIT 1");
        $stmt->execute([$doctorId, $datetime]);
        return $stmt->fetch() === false;
    }
}
