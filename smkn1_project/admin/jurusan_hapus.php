<?php
include '../koneksi.php';
if (!isset($_GET['id'])) { header('Location: dashboard.php'); exit; }
$id = intval($_GET['id']);
mysqli_query($koneksi, "DELETE FROM jurusan WHERE id=$id");
header('Location: dashboard.php');
exit;
?>