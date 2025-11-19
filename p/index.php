<?php
// 1. INCLUDE KONEKSI
include 'koneksi.php'; // Pastikan koneksi.php ada dan berhasil terhubung!

// --- Fungsionalitas Penghitung Pengunjung (Diperbaiki) ---

$ip_address = $_SERVER['REMOTE_ADDR'];
$tanggal    = date('Y-m-d H:i:s');

// 1.A. LOGIKA INSERT PENGUNJUNG UNIK PER HARI
// Cek apakah IP sudah pernah berkunjung hari ini
$check_sql = "SELECT id FROM pengunjung WHERE ip_address = '$ip_address' AND DATE(tanggal_kunjungan) = CURDATE()";
$result = $conn->query($check_sql);

if ($result === FALSE) {
    // Handle error jika query check gagal
    // error_log("Error checking visitor: " . $conn->error); 
    $total_pengunjung = 0; // Set default jika error
} else if ($result->num_rows == 0) {
    // Jika IP belum ada hari ini, tambahkan ke database
    $insert_sql = "INSERT INTO pengunjung (ip_address, tanggal_kunjungan) VALUES ('$ip_address', '$tanggal')";
    $conn->query($insert_sql); 
}

// 1.B. LOGIKA HITUNG TOTAL PENGUNJUNG UNIK
$total_pengunjung_sql = "SELECT COUNT(DISTINCT ip_address) AS total FROM pengunjung";
$total_result = $conn->query($total_pengunjung_sql);

if ($total_result === FALSE) {
     $total_pengunjung = 0;
} else {
    $total_pengunjung = $total_result->fetch_assoc()['total'];
}
// --- Akhir Fungsionalitas Penghitung Pengunjung ---
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">MyWebsite</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="#komentar-section">Komentar</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    
    <div class="row mb-5">
        <div class="col-lg-12 text-center">
            
            <img src="https://via.placeholder.com/1200x400?text=Gambar+Utama+Website+Anda" class="img-fluid rounded shadow-sm mb-4" alt="Hero Image">
            <h1>Selamat Datang di Website Kami!</h1>
            <p class="lead">Temukan berbagai informasi menarik dan layanan terbaik yang kami tawarkan. Kami berkomitmen memberikan konten berkualitas tinggi.</p>
        </div>
    </div>
    
    <div class="alert alert-info text-center">
        <h4 class="mb-0">Total Pengunjung Unik: **<?php echo $total_pengunjung; ?>**</h4>
        <small>Dihitung per alamat IP unik per hari.</small>
    </div>

    <hr>
    
    <div id="komentar-section">
        <h2 class="mb-4">Tinggalkan Komentar</h2>
        <?php include 'komentar.php'; // Memanggil file komentar.php ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>