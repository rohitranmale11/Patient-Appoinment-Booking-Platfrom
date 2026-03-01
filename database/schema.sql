-- Healthcare Patient Appointment Booking System - MySQL Schema (Improved)
-- Run this script to create/upgrade the database and tables.

CREATE DATABASE IF NOT EXISTS patient_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE patient_booking;

-- =============================================================================
-- Specializations (lookup table for doctor specializations)
-- =============================================================================
CREATE TABLE IF NOT EXISTS specializations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_specializations_slug (slug),
    KEY idx_specializations_name (name)
) ENGINE=InnoDB;

-- =============================================================================
-- Users: one row per person (patient, doctor, admin)
-- =============================================================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('patient', 'doctor', 'admin') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_users_email (email),
    KEY idx_users_role (role)
) ENGINE=InnoDB;

-- =============================================================================
-- Patients: 1:1 with users (role = patient)
-- =============================================================================
CREATE TABLE IF NOT EXISTS patients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    date_of_birth DATE NULL,
    phone VARCHAR(50) NULL,
    address TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_patients_user_id (user_id),
    CONSTRAINT fk_patients_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================================
-- Doctors: 1:1 with users (role = doctor)
-- specialization_id links to specializations; speciality kept for custom text
-- =============================================================================
CREATE TABLE IF NOT EXISTS doctors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    specialization_id INT UNSIGNED NULL,
    speciality VARCHAR(255) NULL,
    department VARCHAR(255) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_doctors_user_id (user_id),
    KEY idx_doctors_specialization (specialization_id),
    KEY idx_doctors_status (status),
    CONSTRAINT fk_doctors_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_doctors_specialization FOREIGN KEY (specialization_id) REFERENCES specializations (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================================================
-- Appointments
-- =============================================================================
CREATE TABLE IF NOT EXISTS appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_at DATETIME NOT NULL,
    reason TEXT NULL,
    status ENUM('scheduled', 'cancelled', 'completed', 'no_show') NOT NULL DEFAULT 'scheduled',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_appointments_patient (patient_id),
    KEY idx_appointments_doctor (doctor_id),
    KEY idx_appointments_at (appointment_at),
    KEY idx_appointments_status (status),
    UNIQUE KEY uk_doctor_slot (doctor_id, appointment_at),
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients (id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES doctors (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Seed data
-- =============================================================================
-- Default admin (email: admin@example.com, password: password - change in production)
INSERT IGNORE INTO users (id, email, password_hash, full_name, role) VALUES
(1, 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin');

-- Default specializations
INSERT IGNORE INTO specializations (id, name, slug, description) VALUES
(1, 'General Practice', 'general-practice', 'Primary care and general health'),
(2, 'Cardiology', 'cardiology', 'Heart and cardiovascular system'),
(3, 'Dermatology', 'dermatology', 'Skin, hair, and nails'),
(4, 'Pediatrics', 'pediatrics', 'Children''s health'),
(5, 'Orthopedics', 'orthopedics', 'Bones, joints, and muscles'),
(6, 'Neurology', 'neurology', 'Brain and nervous system'),
(7, 'Psychiatry', 'psychiatry', 'Mental health'),
(8, 'Ophthalmology', 'ophthalmology', 'Eye care');
