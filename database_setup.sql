-- ============================================
-- SIAKAD Sederhana - Database Setup Script
-- CodeIgniter 3 Version
-- ============================================
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- untuk membuat database beserta seluruh tabel.

CREATE DATABASE IF NOT EXISTS db_siakad;
USE db_siakad;

-- ============================================
-- 1. TABEL USERS
-- ============================================
CREATE TABLE users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 2. TABEL MAHASISWA
-- ============================================
CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    angkatan INT(4) NOT NULL,
    user_id INT(11) UNSIGNED,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 3. TABEL DOSEN
-- ============================================
CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama_dosen VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    user_id INT(11) UNSIGNED,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 4. TABEL MATA KULIAH
-- ============================================
CREATE TABLE mata_kuliah (
    kode_mk VARCHAR(20) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT(2) NOT NULL,
    semester INT(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 5. TABEL KRS (Kartu Rencana Studi)
-- ============================================
CREATE TABLE krs (
    id_krs INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20),
    kode_mk VARCHAR(20),
    tahun_akademik VARCHAR(9) NOT NULL,
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 6. TABEL NILAI
-- ============================================
CREATE TABLE nilai (
    id_nilai INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_krs INT(11) UNSIGNED,
    nilai_angka INT(3),
    nilai_huruf VARCHAR(2),
    FOREIGN KEY (id_krs) REFERENCES krs(id_krs) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SEED DATA: Users (Admin, Dosen, Mahasiswa)
-- ============================================
-- Password default:
--   admin   -> admin123
--   dosen   -> sesuai NIDN (D001, D002, D003)
--   mahasiswa -> sesuai NIM (2024001 - 2024005)

-- 1. Admin
INSERT INTO users (id, username, password, role) VALUES
(1, 'admin', '$2y$10$zWNokdNv0Wu5JZjZq2ooWe5eQg0tDmSg/xdg.NIgwZyHJxPmW9MvK', 'admin');

-- 2. Dosen
INSERT INTO users (id, username, password, role) VALUES
(2, 'D001', '$2y$10$1OvNyzZwUv4ZMMMFK9lDF.5ldn.a8Vfq8Op0eZqoJpTIppCqpIqZe', 'dosen'),
(3, 'D002', '$2y$10$/HYnWCm7/x8MQ51JhhUmxuoCwRJX5v9hE17OOiWiBmax6YDlyx3hO', 'dosen'),
(4, 'D003', '$2y$10$F4ZprPUUzhhUYDgnJNcd1udlZ7.tiWAwTNTTshpw7N0Y83MmrwySS', 'dosen');

-- 3. Mahasiswa
INSERT INTO users (id, username, password, role) VALUES
(5, '2024001', '$2y$10$gjDIdm0UXQDHMXOnfXgE5OjNQbc3ah8wPK9j0GxKQh4/0FZIxpu6i', 'mahasiswa'),
(6, '2024002', '$2y$10$NiBuS72O5ZGU8X/pPLN9HOQX7K.uFZRmXctfekglBkOk5eJZnT0N6', 'mahasiswa'),
(7, '2024003', '$2y$10$p7S8bN2OHh5h/mDqq89C2.dQ7l7/Cp/3pcQzuc.m.OMwu3wmMGqKG', 'mahasiswa'),
(8, '2024004', '$2y$10$65YEiqqHIs6BfzNUGJjALOEohQe790UeT6drH2/3jVwKYX6UHe9Kq', 'mahasiswa'),
(9, '2024005', '$2y$10$rGlAa2cfNZxi/mLbLwakfekA7LmtyFcA.AR62pYQHIZxaTEFVeYbC', 'mahasiswa');

-- ============================================
-- SEED DATA: Dosen
-- ============================================
INSERT INTO dosen (nidn, nama_dosen, email, user_id) VALUES
('D001', 'Dr. Budi Santoso',    'budi.santoso@univ.ac.id',    2),
('D002', 'Dr. Siti Aminah',     'siti.aminah@univ.ac.id',     3),
('D003', 'Dr. Ahmad Rizki',     'ahmad.rizki@univ.ac.id',     4);

-- ============================================
-- SEED DATA: Mahasiswa
-- ============================================
INSERT INTO mahasiswa (nim, nama_mahasiswa, jurusan, angkatan, user_id) VALUES
('2024001', 'Andi Pratama',     'Teknik Informatika', 2024, 5),
('2024002', 'Bella Safitri',    'Teknik Informatika', 2024, 6),
('2024003', 'Citra Dewi',       'Sistem Informasi',   2024, 7),
('2024004', 'Dimas Arya',       'Teknik Informatika', 2024, 8),
('2024005', 'Eka Rahmawati',    'Sistem Informasi',   2024, 9);

-- ============================================
-- SEED DATA: Mata Kuliah
-- ============================================
INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester) VALUES
('IF101', 'Algoritma dan Pemrograman', 3, 1),
('IF102', 'Matematika Diskrit',        3, 1),
('IF103', 'Basis Data',                3, 2),
('IF104', 'Pemrograman Web',           3, 2),
('IF105', 'Struktur Data',             3, 3),
('IF106', 'Jaringan Komputer',         3, 4);

-- ============================================
-- SEED DATA: KRS (Kartu Rencana Studi)
-- Tahun Akademik 2025/2026
-- ============================================
INSERT INTO krs (id_krs, nim, kode_mk, tahun_akademik) VALUES
-- Andi: Algoritma, Matdis, Basis Data
(1,  '2024001', 'IF101', '2025/2026'),
(2,  '2024001', 'IF102', '2025/2026'),
(3,  '2024001', 'IF103', '2025/2026'),
-- Bella: Algoritma, Basis Data, Pemweb
(4,  '2024002', 'IF101', '2025/2026'),
(5,  '2024002', 'IF103', '2025/2026'),
(6,  '2024002', 'IF104', '2025/2026'),
-- Citra: Matdis, Basis Data, Struktur Data
(7,  '2024003', 'IF102', '2025/2026'),
(8,  '2024003', 'IF103', '2025/2026'),
(9,  '2024003', 'IF105', '2025/2026'),
-- Dimas: Algoritma, Pemweb, Jaringan
(10, '2024004', 'IF101', '2025/2026'),
(11, '2024004', 'IF104', '2025/2026'),
(12, '2024004', 'IF106', '2025/2026'),
-- Eka: Matdis, Struktur Data, Jaringan
(13, '2024005', 'IF102', '2025/2026'),
(14, '2024005', 'IF105', '2025/2026'),
(15, '2024005', 'IF106', '2025/2026');

-- ============================================
-- SEED DATA: Nilai
-- ============================================
INSERT INTO nilai (id_nilai, id_krs, nilai_angka, nilai_huruf) VALUES
-- Andi
(1,  1,  85, 'A'),   -- Algoritma
(2,  2,  78, 'B'),   -- Matdis
(3,  3,  90, 'A'),   -- Basis Data
-- Bella
(4,  4,  72, 'B'),   -- Algoritma
(5,  5,  88, 'A'),   -- Basis Data
(6,  6,  65, 'C'),   -- Pemweb
-- Citra
(7,  7,  80, 'B'),   -- Matdis
(8,  8,  75, 'B'),   -- Basis Data
(9,  9,  92, 'A'),   -- Struktur Data
-- Dimas
(10, 10, 60, 'C'),   -- Algoritma
(11, 11, 85, 'A'),   -- Pemweb
(12, 12, 70, 'B'),   -- Jaringan
-- Eka
(13, 13, 55, 'C'),   -- Matdis
(14, 14, 88, 'A'),   -- Struktur Data
(15, 15, 77, 'B');   -- Jaringan

-- ============================================
-- RINGKASAN AKUN LOGIN:
-- ============================================
-- | Role      | Username | Password  |
-- |-----------|----------|-----------|
-- | Admin     | admin    | admin123  |
-- | Dosen     | D001     | D001      |
-- | Dosen     | D002     | D002      |
-- | Dosen     | D003     | D003      |
-- | Mahasiswa | 2024001  | 2024001   |
-- | Mahasiswa | 2024002  | 2024002   |
-- | Mahasiswa | 2024003  | 2024003   |
-- | Mahasiswa | 2024004  | 2024004   |
-- | Mahasiswa | 2024005  | 2024005   |
-- ============================================
