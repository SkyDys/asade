<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$nilai = $_POST['nilai'];
$status = ($nilai >= 75) ? 'Lulus' : 'Remidi';

mysqli_query($koneksi, "INSERT INTO siswa (nama, kelas, nilai, status) VALUES ('$nama', '$kelas', '$nilai', '$status')");
header("Location: index.php");
