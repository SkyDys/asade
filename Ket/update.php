<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$nilai = $_POST['nilai'];
$status = ($nilai1+$nilai2+$nilai3+$nilai4 >= 75) ? 'Lulus' : 'Remidi';

mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas', nilai='$nilai', status='$status' WHERE id=$id");
header("Location: index.php");
