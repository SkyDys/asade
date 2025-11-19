CREATE DATABASE IF NOT EXISTS mywebsite;
USE mywebsite;

-- Tabel untuk menghitung pengunjung
CREATE TABLE IF NOT EXISTS website_counter (
    id INT PRIMARY KEY,
    total_visits INT NOT NULL
);

-- Tabel untuk komentar pengunjung
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    text TEXT NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
);
