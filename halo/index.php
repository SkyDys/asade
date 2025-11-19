<?php
session_start();

// Koneksi DB
$conn = new mysqli("localhost", "root", "", "small_business");
if ($conn->connect_error) die("DB Error: " . $conn->connect_error);

// User simulasi
$user_id = 101;
$username = "Budi_Admin";

// Tambah counter pengunjung
$conn->query("UPDATE pengunjung SET jumlah = jumlah + 1 WHERE id = 1");

// Ambil total pengunjung
$res = $conn->query("SELECT jumlah FROM pengunjung WHERE id = 1");
$total_pengunjung = $res->fetch_assoc()['jumlah'];

// Handle komentar baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['teks_komentar'])) {
    $teks = $conn->real_escape_string($_POST['teks_komentar']);
    $conn->query("INSERT INTO komentar (user_id, username, teks) VALUES ($user_id, '$username', '$teks')");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Ambil komentar
$komentar_data = [];
$res = $conn->query("SELECT * FROM komentar ORDER BY tanggal DESC");
while ($row = $res->fetch_assoc()) $komentar_data[] = $row;

// Fungsi XSS
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Small Business</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Small Business</h1>
    <div><strong>Total Pengunjung:</strong> <?php echo $total_pengunjung; ?></div>
    <hr>
    <h2>Komentar</h2>
    <?php foreach ($komentar_data as $k): ?>
        <div class="border p-2 mb-2">
            <strong><?php echo e($k['username']); ?></strong> (<?php echo $k['tanggal']; ?>)<br>
            <?php echo nl2br(e($k['teks'])); ?>
        </div>
    <?php endforeach; ?>
    <hr>
    <h4>Tinggalkan Komentar</h4>
    <form method="POST">
        <textarea name="teks_komentar" class="form-control mb-2" required></textarea>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
</div>
</body>
</html>
