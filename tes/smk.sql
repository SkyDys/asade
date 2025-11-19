CREATE TABLE sekolah (
    id_sekolah INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    visi_misi TEXT NOT NULL,
    tahun_berdiri YEAR NOT NULL
);

CREATE TABLE program_keahlian (
    id_program INT AUTO_INCREMENT PRIMARY KEY,
    nama_program VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL
);

CREATE TABLE guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    mata_pelajaran VARCHAR(50) NOT NULL,
    foto VARCHAR(255)
);

CREATE TABLE prestasi (
    id_prestasi INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    tahun YEAR NOT NULL
);
