<?php
include 'db.php';
$id = $_GET['id']; // ambil ID dari URL
$conn->query("DELETE FROM guru WHERE id_guru=$id");
echo "Data guru berhasil dihapus!";
?>
