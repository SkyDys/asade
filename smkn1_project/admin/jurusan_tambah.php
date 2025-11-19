<?php
include '../koneksi.php';
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $desk = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    mysqli_query($koneksi, "INSERT INTO jurusan (nama,deskripsi) VALUES ('$nama','$desk')");
    header('Location: dashboard.php');
    exit;
}
?>
<h2>Tambah Jurusan</h2>
<form method="post">
    Nama Jurusan: <input type="text" name="nama" required><br><br>
    Deskripsi: <textarea name="deskripsi" required></textarea><br><br>
    <button name="simpan">Simpan</button>
</form>