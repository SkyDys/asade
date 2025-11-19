CREATE DATABASE IF NOT EXISTS smkn1;
USE smkn1;
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);
INSERT INTO admin (username,password) VALUES ('admin','admin123');
CREATE TABLE IF NOT EXISTS jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    deskripsi TEXT
);
INSERT INTO jurusan (nama,deskripsi) VALUES
('Teknik Komputer dan Jaringan (TKJ)','Pembelajaran tentang jaringan komputer, konfigurasi server dan maintenance.'),
('Rekayasa Perangkat Lunak (RPL)','Pembelajaran pemrograman, pembuatan aplikasi, database, dan pengujian perangkat lunak.'),
('Teknik Kendaraan Ringan','Pembelajaran perawatan dan perbaikan kendaraan bermotor.'),
('Akuntansi dan Keuangan','Pembelajaran pembukuan, laporan keuangan, dan perpajakan dasar.'),
('Bisnis Daring dan Pemasaran','Pembelajaran pemasaran digital, toko online, dan strategi bisnis daring.');