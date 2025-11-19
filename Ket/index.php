<?php include 'koneksi.php'; ?>

<h2>Form Input Siswa</h2>
<form method="POST" action="simpan.php">
    Nama: <input type="text" name="nama"><br>
    Kelas: <input type="text" name="kelas"><br>
    Nilai: <input type="number" name="nilai"><br>
    <input type="submit" value="Simpan">
</form>

<h2>Data Siswa</h2>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Nilai</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM siswa");
    while ($d = mysqli_fetch_array($data)) {
        echo "<tr>
            <td>$d[nama]</td>
            <td>$d[kelas]</td>
            <td>$d[nilai]</td>
            <td>$d[status]</td>
            <td>
                <a href='edit.php?id=$d[id]'>Edit</a> |
                <a href='hapus.php?id=$d[id]'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>