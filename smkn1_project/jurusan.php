<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Jurusan - SMK Negeri 1 Bukateja</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h2>Daftar Jurusan</h2>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Jurusan</th>
            <th>Deskripsi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM jurusan");
        while ($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['nama']); ?></td>
                <td><?= nl2br(htmlspecialchars($d['deskripsi'])); ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>