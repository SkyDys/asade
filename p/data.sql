CREATE TABLE pengunjung(
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR (45) UNIQUE,
    tanggal_kunjungan DATETIME );
    
    CREATE TABLE komentar(
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(50) NOT NULL,
        isi_komentar TEXT NOT NULL,
        tanggal_buat DATETIME DEFAULT CURRENT_TIMESTAMP);