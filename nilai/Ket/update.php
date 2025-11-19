<?php
include 'koneksi.php';

$id = $_POST['id'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$nilai1 = $_POST['nilai1'];
$nilai2 = $_POST['nilai2'];
$nilai3 = $_POST['nilai3'];
$nilai4 = $_POST['nilai4'];
$jumlah = ($nilai1+$nilai2+$nilai3+$nilai4);
$rata = (($nilai1+$nilai2+$nilai3+$nilai4)/4);
$status = ($rata >= 75) ? 'Lulus' : 'Remidi';

mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas', jurusan='$jurusan', nilai1='$nilai1', nilai2='$nilai2', nilai3='$nilai3', nilai4='$nilai4', jumlah='$jumlah', rata='$rata', status='$status' WHERE id=$id");
header("Location: index.php");