<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Data Siswa</h2>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $d['id'] ?>">
    Nama: <input type="text" name="nama" value="<?= $d['nama'] ?>"><br>
    Kelas: <input type="text" name="kelas" value="<?= $d['kelas'] ?>"><br>
    Nilai: <input type="number" name="nilai" value="<?= $d['nilai'] ?>"><br>
    <input type="submit" value="Update">
</form>