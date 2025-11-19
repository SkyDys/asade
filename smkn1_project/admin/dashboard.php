<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Dashboard Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>Dashboard Admin</h2>
<p>Selamat datang, <?= htmlspecialchars($_SESSION['admin']); ?> | <a href="logout.php">Logout</a></p>
<a href="jurusan_tambah.php">Tambah Jurusan</a>
<hr>
<table width="100%">
<tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM jurusan");
while ($d = mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['nama']); ?></td>
        <td><?= nl2br(htmlspecialchars($d['deskripsi'])); ?></td>
        <td>
            <a href="jurusan_edit.php?id=<?= $d['id']; ?>">Edit</a> |
            <a href="jurusan_hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
<?php } ?>
</table>
</body>
</html>