CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Praktikum 10 + 11
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
);

-- Praktikum 10 (CRUD) + 12 (API)
CREATE TABLE IF NOT EXISTS artikel (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(200) NOT NULL,
    isi        TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, isi) VALUES
('Belajar PHP OOP', 'Class, object, constructor, dan visibility adalah dasar OOP di PHP.'),
('Pengenalan REST API', 'REST API memakai HTTP method dan JSON untuk bertukar data.');

-- Jadikan akun admin (jalankan SETELAH registrasi akun tersebut):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
