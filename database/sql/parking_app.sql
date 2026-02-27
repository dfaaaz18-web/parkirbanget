-- SQL Schema untuk Aplikasi Parkir
-- Sesuaikan nama database sesuai kebutuhan

CREATE DATABASE IF NOT EXISTS parking_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE parking_app;

-- ============================================
-- Tabel: tb_user
-- ============================================

CREATE TABLE IF NOT EXISTS tb_user (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'owner') NOT NULL DEFAULT 'petugas',
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel: tb_kendaraan
-- ============================================

CREATE TABLE IF NOT EXISTS tb_kendaraan (
    id_kendaraan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan ENUM('motor', 'mobil') NOT NULL,
    plat_kendaraan VARCHAR(20) NOT NULL,
    warna VARCHAR(50) DEFAULT NULL,
    pemilik_kendaraan VARCHAR(100) DEFAULT NULL,
    id_user INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_kendaraan_user
        FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_kendaraan_plat ON tb_kendaraan (plat_kendaraan);

-- ============================================
-- Tabel: tb_tarif
-- ============================================

CREATE TABLE IF NOT EXISTS tb_tarif (
    id_tarif INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan ENUM('motor', 'mobil') NOT NULL,
    tarif_per_jam DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT uc_tarif_jenis UNIQUE (jenis_kendaraan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel: tb_area_parkir
-- ============================================

CREATE TABLE IF NOT EXISTS tb_area_parkir (
    id_area INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_area VARCHAR(100) NOT NULL,
    kapasitas INT UNSIGNED NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel: tb_transaksi
-- ============================================

CREATE TABLE IF NOT EXISTS tb_transaksi (
    id_transaksi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kendaraan INT UNSIGNED NOT NULL,
    waktu_masuk DATETIME NOT NULL,
    waktu_keluar DATETIME DEFAULT NULL,
    durasi INT UNSIGNED DEFAULT NULL, -- durasi dalam jam
    biaya_total DECIMAL(10,2) DEFAULT NULL,
    status ENUM('masuk', 'keluar') NOT NULL DEFAULT 'masuk',
    id_user INT UNSIGNED NOT NULL, -- petugas
    id_area INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_transaksi_kendaraan
        FOREIGN KEY (id_kendaraan) REFERENCES tb_kendaraan(id_kendaraan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_transaksi_user
        FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_transaksi_area
        FOREIGN KEY (id_area) REFERENCES tb_area_parkir(id_area)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_transaksi_status ON tb_transaksi (status);
CREATE INDEX idx_transaksi_waktu_masuk ON tb_transaksi (waktu_masuk);

-- ============================================
-- Tabel: tb_log_aktivitas
-- ============================================

CREATE TABLE IF NOT EXISTS tb_log_aktivitas (
    id_log INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNSIGNED NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    waktu_aktivitas DATETIME NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_log_user
        FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Data Awal (opsional)
-- ============================================

-- Isi tarif default untuk motor dan mobil
INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam)
VALUES
    ('motor', 2000.00),
    ('mobil', 5000.00)
ON DUPLICATE KEY UPDATE
    tarif_per_jam = VALUES(tarif_per_jam);

