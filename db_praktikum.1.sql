CREATE DATABASE IF NOT EXISTS db_pratikum;
USE db_pratikum;

CREATE TABLE mata_kuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    jenis ENUM('wajib', 'pilihan') NOT NULL,
    dosen_pengampu VARCHAR(100) NOT NULL
);

INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu) VALUES
('IF101', 'Algoritma Pemrograman', 3, 1, 'wajib', 'Budi Santoso'),
('IF102', 'Matematika Diskrit', 3, 1, 'wajib', 'Andi Wijaya'),
('IF201', 'Basis Data', 3, 2, 'wajib', 'Siti Aminah'),
('IF202', 'Pemrograman Web', 3, 2, 'wajib', 'Rudi Hartono'),
('IF301', 'Kecerdasan Buatan', 3, 3, 'pilihan', 'Dewi Lestari'),
('IF302', 'Jaringan Komputer', 3, 3, 'wajib', 'Agus Setiawan'),
('IF303', 'Multimedia', 2, 3, 'pilihan', 'Rina Putri'),
('IF304', 'Sistem Operasi', 3, 3, 'wajib', 'Dedi Kurniawan');

SELECT * FROM mata_kuliah
