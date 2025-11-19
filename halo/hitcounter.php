<?php
header('Content-Type: application/json');

$host = "localhost";
$db   = "komentar_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}

// Update jumlah pengunjung
$conn->query("UPDATE pengunjung SET jumlah = jumlah + 1 WHERE id = 1");

// Ambil jumlah terbaru
$result = $conn->query("SELECT jumlah FROM pengunjung WHERE id = 1 LIMIT 1");
$row = $result->fetch_assoc();

echo json_encode(["total" => (int)$row['jumlah']]);
$conn->close();
