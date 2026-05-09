-- ════════════════════════════════════════════
--  Wedding Invitation Database
--  Jalankan file ini sekali di phpMyAdmin
-- ════════════════════════════════════════════
CREATE DATABASE IF NOT EXISTS wedding_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wedding_db;

-- ── RSVP ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS rsvp (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(120) NOT NULL,
    jumlah     TINYINT      NOT NULL DEFAULT 1,
    status     ENUM('hadir','tidak') NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── UCAPAN ────────────────────────────────────
CREATE TABLE IF NOT EXISTS ucapan (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(120) NOT NULL,
    pesan      TEXT         NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── FOTO PREWEDDING ───────────────────────────
-- Menyimpan path foto prewedding yang di-upload admin
CREATE TABLE IF NOT EXISTS gallery_photos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename   VARCHAR(255) NOT NULL,
    filepath   VARCHAR(500) NOT NULL,
    urutan     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    aktif      TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_urutan (urutan),
    INDEX idx_aktif (aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── MUSIK BACKGROUND ─────────────────────────
-- Menyimpan musik yang di-upload admin
CREATE TABLE IF NOT EXISTS background_music (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename   VARCHAR(255) NOT NULL,
    filepath   VARCHAR(500) NOT NULL,
    judul      VARCHAR(200) NOT NULL DEFAULT '',
    aktif      TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_aktif (aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── PENGATURAN (Dana, dll) ────────────────────
-- Key-value store untuk pengaturan umum
CREATE TABLE IF NOT EXISTS settings (
    `key`      VARCHAR(100) PRIMARY KEY,
    `value`    TEXT,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Isi default pengaturan
INSERT INTO settings (`key`, `value`) VALUES
('dana_nomor',    '08123456789'),
('dana_nama',     'Rizky Pratama'),
('dana_aktif',    '1'),
('dana_ovo_nomor',''),
('dana_ovo_nama', ''),
('dana_ovo_aktif','0')
ON DUPLICATE KEY UPDATE `key`=`key`;
