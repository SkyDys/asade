<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">MyWebsite</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#komentar-section">Komentar</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center mb-5">Informasi Profil dan Kontak</h1>

    <div class="row">
        
        <div class="col-md-4 text-center">
            <img src="https://via.placeholder.com/200x200?text=Foto+Anda" class="rounded-circle mb-3 shadow" alt="Foto Profil">
            <h2>Nama/Perusahaan Anda</h2>
            <p class="text-muted">Desainer Web | Developer | Pengusaha</p>
            <hr>
            <p>Kami adalah tim yang berdedikasi untuk memberikan solusi digital terbaik. Berpengalaman lebih dari 5 tahun di bidang pembuatan website yang interaktif dan *user-friendly*.</p>
        </div>

        <div class="col-md-8">
            <div class="card shadow p-4">
                <h3 class="mb-4">Kontak Kami</h3>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        **<i class="fas fa-map-marker-alt"></i> Alamat:** Jalan Sukses No. 123, Kota Bahagia, 12345
                    </li>
                    <li class="list-group-item">
                        **<i class="fas fa-phone"></i> Nomor HP:** +62 812 3456 7890
                    </li>
                    <li class="list-group-item">
                        **<i class="fas fa-envelope"></i> Email:** halo@websiteanda.com
                    </li>
                </ul>

                <h3 class="mt-4 mb-3">Media Sosial</h3>
                <div>
                    <a href="https://instagram.com/" class="btn btn-outline-danger me-2" target="_blank">Instagram</a>
                    <a href="https://twitter.com/" class="btn btn-outline-info me-2" target="_blank">X (Twitter)</a>
                    <a href="https://linkedin.com/" class="btn btn-outline-primary" target="_blank">LinkedIn</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>