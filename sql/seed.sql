-- Seed data voor Vrijwilligers Platform
USE `gouden-schoen`;

-- Test users (wachtwoord voor alle: "password")
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@vrijwilligers.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('jan_smit', 'jan@example.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'volunteer'),
('maria_jansen', 'maria@example.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'volunteer');

-- Test taken (created_by = 1, de admin)
INSERT INTO tasks (title, description, location, date, created_by) VALUES
('Voedselbankhelper', 'Help mee bij het sorteren en uitdelen van voedselpakketten voor mensen in nood.', 'Voedselbank Utrecht', '2025-11-15 10:00:00', 1),
('Evenement Ondersteuning', 'Assisteer bij het jaarlijkse zomerevenement. Taken omvatten opbouw, begeleiding bezoekers en afbraak.', 'Stadspark Amsterdam', '2025-12-20 09:00:00', 1),
('Park Schoonmaakactie', 'Doe mee met onze maandelijkse schoonmaakactie in het Vondelpark.', 'Vondelpark Amsterdam', '2025-11-08 13:00:00', 1),
('Kinderopvang', 'Help bij de opvang van kinderen tijdens een gemeenschapsevenement.', 'Gemeenschapshuis Rotterdam', '2025-11-22 14:00:00', 1),
('Administratieve Hulp', 'Ondersteuning nodig bij administratieve taken zoals archivering en data-invoer.', 'Kantoor Den Haag', '2025-11-30 09:00:00', 1);

-- Test inschrijvingen
INSERT INTO task_signups (task_id, user_id) VALUES
(1, 2),
(1, 3),
(2, 2),
(3, 3);

