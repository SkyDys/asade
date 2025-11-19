<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "komentar_db";  // 🔵 WAJIB SAMA DENGAN DATABASE YANG ANDA BUAT

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
