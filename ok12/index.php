<?php
// File: index.php (Harus dijalankan oleh PHP Server)

// PENTING: Pastikan file db_config.php sudah dikonfigurasi dengan benar
include 'db_config.php'; 

// --- LOGIKA PENGHITUNG PENGUNJUNG DARI DATABASE ---
$sql_select = "SELECT total_visits FROM website_counter WHERE id = 1";
$result = $conn->query($sql_select);
$current_visits = 0;

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $current_visits = $row['total_visits'];
}

// Tambah hitungan (+1) dan perbarui di Database
$new_visits = $current_visits + 1;
$sql_update_or_insert = "
    INSERT INTO website_counter (id, total_visits) VALUES (1, $new_visits) 
    ON DUPLICATE KEY UPDATE total_visits = $new_visits
";
$conn->query($sql_update_or_insert);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Pribadi Terpisah (PHP/MySQL)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
    
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-scrolled-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#">MyWebsite</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="#komentar">Komentar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home" class="header-video text-center">
        <img src="https://miro.medium.com/1*K78ikzusTfw3H6tiALjE-Q.jpeg" alt="Background Image" id="headerImage">
        
        <div class="video-overlay"></div>

        <div class="container header-content">
            <h1 class="display-4">Selamat Datang di Website Saya!</h1>
            <p class="lead">Temukan lebih banyak tentang saya dan apa yang saya lakukan di sini.</p>
            <a href="#profile" class="btn btn-primary btn-lg mt-3">Mulai Jelajahi</a>
        </div>
    </header>

    <section id="profile" class="section-padding bg-light">
        <div class="container">
            <h2 class="text-center mb-4">🗣️ Profile & Perkenalan</h2>
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="p.jpeg" class="img-fluid rounded-circle mb-3" alt="Foto Profil">
                </div>
                <div class="col-md-8">
                    <h3>Halo, Saya ????</h3>
                    <p>Saya adalah seorang !!!!!!!!!!!!. Saya membuat website ini untuk berbagi hal-hal menakjubkan dari kantong ajaib!</p>
                    <p>Visi saya adalah menciptakan masa depan yang lebih baik. Misi saya adalah membantu Nobita (dan pengunjung situs ini) dari masalah.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="section-padding">
        <div class="container">
            <h2 class="text-center mb-4">📞 Kontak Saya</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong><i class="fas fa-map-marker-alt me-2"></i> Alamat:</strong> Jl. Peak No. 12345, Kota Bermuda</li>
                        <li class="list-group-item"><strong><i class="fas fa-phone me-2"></i> Nomor HP:</strong> +62 812-xxxx-xxxx</li>
                        <li class="list-group-item"><strong><i class="fas fa-envelope me-2"></i> Email:</strong> Doraemon.---@email.com</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="komentar" class="section-padding bg-light">
        <div class="container">
            <h2 class="text-center mb-4">💬 Tinggalkan Komentar</h2>
            
            <div class="alert alert-info text-center mb-4">
                Total Pengunjung Saat Ini: <span id="visitor-count">
                    <?php echo $new_visits; ?>
                </span>
            </div>

            <div class="card p-4 mb-5">
                <h4>Tulis Komentar Anda</h4>
                <form id="comment-form">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="komentar-text" class="form-label">Komentar</label>
                        <textarea class="form-control" id="komentar-text" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Kirim Komentar</button>
                </form>
            </div>

            <h4>Komentar Pengunjung</h4>
            <div id="comments-list">
                </div>
        </div>
    </section>

    <footer class="bg-dark text-white p-5">
        <div class="container text-center">
            
            <div class="mb-4">
                <a href="#" class="text-white mx-3" target="_blank" title="YouTube"><i class="fab fa-youtube fa-2x"></i></a>
                <a href="#" class="text-white mx-3" target="_blank" title="TikTok"><i class="fab fa-tiktok fa-2x"></i></a>
                <a href="#" class="text-white mx-3" target="_blank" title="Instagram"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="#" class="text-white mx-3" target="_blank" title="Twitter"><i class="fab fa-twitter fa-2x"></i></a>
                <a href="#" class="text-white mx-3" target="_blank" title="Facebook"><i class="fab fa-facebook-f fa-2x"></i></a>
            </div>

            <p class="lead mb-0">
                &copy; 2025 ALOK HTML. Semua Hak Di XML.
            </p>
            <p class="text-muted small mt-1">Dibuat dan dirancang dengan Bootstrap & PHP/MySQL.</p>

        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="script.js"></script>
</body>
</html>

<?php 
// Tutup koneksi database setelah semua selesai
if (isset($conn)) {
    $conn->close(); 
}
?>