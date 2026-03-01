-- Run this on an existing database to add specializations support.
USE patient_booking;

CREATE TABLE IF NOT EXISTS specializations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_specializations_slug (slug)
) ENGINE=InnoDB;

INSERT IGNORE INTO specializations (id, name, slug, description) VALUES
(1, 'General Practice', 'general-practice', 'Primary care and general health'),
(2, 'Cardiology', 'cardiology', 'Heart and cardiovascular system'),
(3, 'Dermatology', 'dermatology', 'Skin, hair, and nails'),
(4, 'Pediatrics', 'pediatrics', 'Children''s health'),
(5, 'Orthopedics', 'orthopedics', 'Bones, joints, and muscles'),
(6, 'Neurology', 'neurology', 'Brain and nervous system'),
(7, 'Psychiatry', 'psychiatry', 'Mental health'),
(8, 'Ophthalmology', 'ophthalmology', 'Eye care');

-- Add specialization_id to doctors (run once; if column exists, skip these two lines)
ALTER TABLE doctors ADD COLUMN specialization_id INT UNSIGNED NULL AFTER user_id;
ALTER TABLE doctors ADD CONSTRAINT fk_doctors_specialization FOREIGN KEY (specialization_id) REFERENCES specializations (id) ON DELETE SET NULL;
