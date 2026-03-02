-- ==================== CREATE DATABASE ====================
CREATE DATABASE IF NOT EXISTS clinic_appointments;
USE clinic_appointments;

-- ==================== CREATE APPOINTMENTS TABLE ====================
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(20) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT NOT NULL,
    notes TEXT,
    status VARCHAR(50) DEFAULT 'En attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_specialty (specialty)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== CREATE DOCTORS TABLE ====================
CREATE TABLE IF NOT EXISTS doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_specialty (specialty),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== INSERT SAMPLE DOCTORS ====================
INSERT INTO doctors (name, specialty, phone, email) VALUES
('Dr. Jean Dupont', 'Cardiologie', '+33123456789', 'jean.dupont@clinique.com'),
('Dr. Marie Lefebvre', 'Cardiologie', '+33123456790', 'marie.lefebvre@clinique.com'),
('Dr. Pierre Martin', 'Cardiologie', '+33123456791', 'pierre.martin@clinique.com'),
('Dr. Sophie Bernard', 'Pédiatrie', '+33123456792', 'sophie.bernard@clinique.com'),
('Dr. Luc Rousseau', 'Pédiatrie', '+33123456793', 'luc.rousseau@clinique.com'),
('Dr. Emma Dubois', 'Pédiatrie', '+33123456794', 'emma.dubois@clinique.com');
