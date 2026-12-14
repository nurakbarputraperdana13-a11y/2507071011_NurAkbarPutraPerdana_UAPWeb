-- =====================================================================
-- SIM-LAB — Sistem Peminjaman Inventaris Laboratorium
-- UAP Pemrograman Berbasis Web (Pertemuan 16)
-- NPM  : 2507071011
-- Nama : Nur Akbar Putra Perdana
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_uap_simlab
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE db_uap_simlab;

-- ---------------------------------------------------------------------
-- Tabel users: akun asisten laboratorium
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- Tabel peminjaman: data inventaris yang dipinjam
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_alat VARCHAR(20) NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT NOT NULL,
    kondisi VARCHAR(30) NOT NULL,
    perlengkapan VARCHAR(150) DEFAULT NULL,
    tanggal_pinjam DATE NOT NULL,
    jam_pinjam TIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- Data contoh agar tabel langsung terisi saat penilaian
-- ---------------------------------------------------------------------
INSERT INTO peminjaman
    (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam)
VALUES
    ('LAB-PRJ-01', 'Proyektor Epson EB-X06', 'Proyektor', 2, 'Baik', 'Kabel Power, Tas/Case, Manual Book', '2026-12-10', '08:30:00'),
    ('LAB-RTR-02', 'Router Mikrotik RB951', 'Jaringan', 4, 'Baik', 'Kabel Power, Manual Book', '2026-12-11', '10:00:00'),
    ('LAB-MTM-04', 'Multimeter Digital Sanwa', 'Alat Ukur', 3, 'Perlu Kalibrasi', 'Tas/Case, Manual Book', '2026-12-12', '13:15:00'),
    ('LAB-AUD-05', 'Speaker Aktif JBL EON', 'Audio', 1, 'Baik', 'Kabel Power, Tas/Case', '2026-12-13', '09:45:00');
