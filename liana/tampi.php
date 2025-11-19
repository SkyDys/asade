<?php
$koneksi = new mysqli("localhost", "root", "", "db_lin");

$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$nilai = $_POST['nilai'];
$status = ($nilai >= 75) ? "Lulus" : "Remidi";

$sql = "INSERT INTO nilai_siswa (nama, kelas, nilai, status) VALUES ('$nama', '$kelas', $nilai, '$status')";
$koneksi->query($sql);

echo "Data berhasil disimpan. Status: $status";
?>