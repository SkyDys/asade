<?php
// File: db_config.php
$servername = "localhost"; 
$username = "root"; // Umumnya 'root' untuk XAMPP/Laragon
$password = ""; // Umumnya kosong untuk XAMPP/Laragon
$dbname = "web"; // Harus sama dengan nama database yang Anda buat

// Buat Koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek Koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>