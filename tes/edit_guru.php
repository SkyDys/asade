<?php
include 'db.php';
$id = $_GET['id']; // ambil ID dari URL
$guru = $conn->query("SELECT * FROM guru WHERE id_guru=$id")->fetch_assoc();

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $mapel = $_POST['mata_pelajaran'];

    $sql = "UPDATE guru SET nama='$nama', mata_pelajaran='$mapel' WHERE id_guru=$id";
    $conn->query($sql);
    echo "Data guru berhasil diperbarui!";
}
?>

<form method="post">
    Nama: <input type="text" name="nama" value="<?= $guru['nama'] ?>"><br>
    Mata Pelajaran: <input type="text" name="mata_pelajaran" value="<?= $guru['mata_pelajaran'] ?>"><br>
    <input type="submit" name="submit" value="Update Guru">
</form>
