-- ============================================
-- Database: futsal_db
-- ============================================

CREATE DATABASE IF NOT EXISTS futsal_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE futsal_db;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Lapangan
CREATE TABLE IF NOT EXISTS lapangan (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan  VARCHAR(100) NOT NULL,
    tipe_lapangan  VARCHAR(50)  NOT NULL,
    harga_per_jam  INT          NOT NULL,
    deskripsi      TEXT,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Booking
CREATE TABLE IF NOT EXISTS booking (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT          NOT NULL,
    lapangan_id       INT          NOT NULL,
    tanggal           DATE         NOT NULL,
    jam_mulai         TIME         NOT NULL,
    jam_selesai       TIME         NOT NULL,
    total_harga       INT          NOT NULL,
    bukti_pembayaran  VARCHAR(255) DEFAULT NULL,
    status            ENUM('pending', 'disetujui', 'ditolak', 'selesai') NOT NULL DEFAULT 'pending',
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (lapangan_id) REFERENCES lapangan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Seed Data
-- ============================================

-- Admin default (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@futsal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Lapangan contoh
INSERT INTO lapangan (nama_lapangan, tipe_lapangan, harga_per_jam, deskripsi) VALUES
('Lapangan A', 'Rumput Sintetis', 100000, 'Lapangan indoor dengan rumput sintetis premium'),
('Lapangan B', 'Vinyl', 85000,  'Lapangan dengan lantai vinyl anti-slip'),
('Lapangan C', 'Parket', 90000, 'Lapangan parket kayu indoor ber-AC');
