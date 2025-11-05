-- ============================================
-- COMPLETE SQL VOOR VRIJWILLIGERS PLATFORM
-- Kopieer deze hele file en plak in phpMyAdmin SQL tab
-- ============================================

-- Gebruik de database
USE `gouden-schoen`;

-- ============================================
-- STAP 1: Maak tabellen aan (als ze niet bestaan)
-- ============================================

-- Tabel: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'volunteer') DEFAULT 'volunteer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT email UNIQUE (email),
    CONSTRAINT username UNIQUE (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: tasks
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    location VARCHAR(255) NULL,
    date DATETIME NULL,
    created_by INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: task_signups
CREATE TABLE IF NOT EXISTS task_signups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    signed_up_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_signup UNIQUE (task_id, user_id),
    INDEX user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- STAP 2: Verwijder oude test data (optioneel)
-- ============================================

-- Uncomment de volgende regels als je opnieuw wilt beginnen:
-- DELETE FROM task_signups;
-- DELETE FROM tasks;
-- DELETE FROM users;

-- ============================================
-- STAP 3: Voeg test users toe
-- ============================================

-- Wachtwoord voor ALLE accounts: "password"
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@vrijwilligers.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('jan_smit', 'jan@example.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'volunteer'),
('maria_jansen', 'maria@example.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'volunteer');

-- ============================================
-- STAP 4: Voeg test taken toe
-- ============================================

INSERT INTO tasks (title, description, location, date, created_by) VALUES
('Voedselbankhelper', 'Help mee bij het sorteren en uitdelen van voedselpakketten voor mensen in nood.', 'Voedselbank Utrecht', '2025-11-15 10:00:00', 1),
('Evenement Ondersteuning', 'Assisteer bij het jaarlijkse zomerevenement. Taken omvatten opbouw, begeleiding bezoekers en afbraak.', 'Stadspark Amsterdam', '2025-12-20 09:00:00', 1),
('Park Schoonmaakactie', 'Doe mee met onze maandelijkse schoonmaakactie in het Vondelpark.', 'Vondelpark Amsterdam', '2025-11-08 13:00:00', 1),
('Kinderopvang', 'Help bij de opvang van kinderen tijdens een gemeenschapsevenement.', 'Gemeenschapshuis Rotterdam', '2025-11-22 14:00:00', 1),
('Administratieve Hulp', 'Ondersteuning nodig bij administratieve taken zoals archivering en data-invoer.', 'Kantoor Den Haag', '2025-11-30 09:00:00', 1);

-- ============================================
-- STAP 5: Voeg test inschrijvingen toe
-- ============================================

INSERT INTO task_signups (task_id, user_id) VALUES
(1, 2),
(1, 3),
(2, 2),
(3, 3);

-- ============================================
-- KLAAR! Verificatie queries:
-- ============================================

-- Toon alle users met hun rol:
SELECT id, username, email, role FROM users;

-- Toon alle taken:
SELECT id, title, location, date FROM tasks;

-- Toon alle inschrijvingen:
SELECT ts.id, u.username, t.title
FROM task_signups ts
JOIN users u ON ts.user_id = u.id
JOIN tasks t ON ts.task_id = t.id;

-- ============================================
-- TEST ACCOUNTS:
-- ============================================
-- Admin:
--   Email: admin@vrijwilligers.nl
--   Wachtwoord: password
--
-- Vrijwilliger 1:
--   Email: jan@example.nl
--   Wachtwoord: password
--
-- Vrijwilliger 2:
--   Email: maria@example.nl
--   Wachtwoord: password
-- ============================================

