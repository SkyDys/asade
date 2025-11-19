<?php
include '../koneksi.php';
if (!isset($_GET['id'])) { header('Location: dashboard.php'); exit; }
$id = intval($_GET['id']);
$q = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE id=$id");
$d = mysqli_fetch_array($q);
if (!$d) { echo 'Data tidak ditemukan.'; exit; }
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $desk = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    mysqli_query($koneksi, "UPDATE jurusan SET nama='$nama', deskripsi='$desk' WHERE id=$id");
    header('Location: dashboard.php');
    exit;
}
?>
<h2>Edit Jurusan</h2>
<form method="post">
    Nama Jurusan: <input type="text" name="nama" value="<?= htmlspecialchars($d['nama']); ?>" required><br><br>
    Deskripsi: <textarea name="deskripsi" required><?= htmlspecialchars($d['deskripsi']); ?></textarea><br><br>
    <button name="update">Update</button>
</form>