-- ============================================
-- Salon Booking System - Schema MySQL
-- ============================================

CREATE TABLE users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    phone      VARCHAR(20),
    role       ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    description  TEXT,
    duration_min INT NOT NULL DEFAULT 30,
    price        DECIMAL(8,2) NOT NULL,
    active       TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE staff (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    bio    TEXT,
    photo  VARCHAR(255),
    active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE staff_hours (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id    INT UNSIGNED NOT NULL,
    day_of_week TINYINT NOT NULL CHECK (day_of_week BETWEEN 0 AND 6),
    start_time  TIME NOT NULL,
    end_time    TIME NOT NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED,
    service_id INT UNSIGNED,
    staff_id   INT UNSIGNED,
    date       DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time   TIME NOT NULL,
    status     ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
    notes      TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    FOREIGN KEY (staff_id)   REFERENCES staff(id)    ON DELETE SET NULL
);

CREATE INDEX idx_bookings_date   ON bookings(date);
CREATE INDEX idx_bookings_user   ON bookings(user_id);
CREATE INDEX idx_bookings_staff  ON bookings(staff_id);
CREATE INDEX idx_bookings_status ON bookings(status);

INSERT INTO services (name, description, duration_min, price) VALUES
('Strzyżenie damskie',     'Mycie, strzyżenie i stylizacja',       60,  120.00),
('Strzyżenie męskie',      'Strzyżenie klasyczne lub nowoczesne',  30,   60.00),
('Koloryzacja',            'Koloryzacja jednolita z pielęgnacją', 120,  220.00),
('Balayage',               'Technika rozświetlenia włosów',       150,  320.00),
('Keratynowe prostowanie', 'Wygładzenie i pielęgnacja keratyną',  120,  280.00),
('Manicure klasyczny',     'Opracowanie paznokci + lakier',        45,   70.00),
('Pedicure',               'Pedicure pielęgnacyjny',               60,   90.00);

INSERT INTO staff (name, bio) VALUES
('Karolina Wiśniewska', 'Stylistka z 8-letnim doświadczeniem, specjalistka od koloryzacji.'),
('Marta Zielińska',     'Ekspertka od nowoczesnych cięć i stylizacji ślubnych.'),
('Piotr Nowak',         'Mistrz strzyżeń męskich i brodowania.');

INSERT INTO staff_hours (staff_id, day_of_week, start_time, end_time)
SELECT s.id, d.day, '09:00:00', '18:00:00'
FROM staff s
JOIN (
    SELECT 1 AS day UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5
) d;

INSERT INTO staff_hours (staff_id, day_of_week, start_time, end_time)
SELECT id, 6, '09:00:00', '15:00:00' FROM staff;

INSERT INTO bookings (user_id, service_id, staff_id, date, start_time, end_time, status) VALUES
(2, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '11:00:00', 'confirmed'),
(2, 6, 3, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '14:00:00', '14:45:00', 'pending');