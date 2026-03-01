-- =============================================================================
-- Fix: Add specializations table and doctors.specialization_id
-- Run this script ONCE on your existing database when you see:
--   "Unknown column 'd.specialization_id' in 'on clause'"
-- =============================================================================

USE patient_booking;

-- Step 1: Create specializations table if it doesn't exist
CREATE TABLE IF NOT EXISTS specializations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_specializations_slug (slug),
    KEY idx_specializations_name (name)
) ENGINE=InnoDB;

-- Step 2: Seed specializations (IGNORE = skip if row exists)
INSERT IGNORE INTO specializations (id, name, slug, description) VALUES
(1, 'General Practice', 'general-practice', 'Primary care and general health'),
(2, 'Cardiology', 'cardiology', 'Heart and cardiovascular system'),
(3, 'Dermatology', 'dermatology', 'Skin, hair, and nails'),
(4, 'Pediatrics', 'pediatrics', 'Children''s health'),
(5, 'Orthopedics', 'orthopedics', 'Bones, joints, and muscles'),
(6, 'Neurology', 'neurology', 'Brain and nervous system'),
(7, 'Psychiatry', 'psychiatry', 'Mental health'),
(8, 'Ophthalmology', 'ophthalmology', 'Eye care');

-- Step 3: Add specialization_id to doctors (run only once)
-- If you get "Duplicate column name 'specialization_id'", the column already exists - skip to Step 4 or stop.
ALTER TABLE doctors ADD COLUMN specialization_id INT UNSIGNED NULL AFTER user_id;

-- Step 4: Add foreign key (MySQL will create an index on specialization_id automatically)
-- If you get "Duplicate foreign key constraint", the constraint already exists - stop.
ALTER TABLE doctors ADD CONSTRAINT fk_doctors_specialization
    FOREIGN KEY (specialization_id) REFERENCES specializations (id) ON DELETE SET NULL;
