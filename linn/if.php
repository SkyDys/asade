<html>
<head>
    <title>Form Penilaian</title>
</head>
<body>
    <h2>Form Penilaian Siswa</h2>
    <form method="POST" action="">
        <label>Nis:</label><br>
        <input type="text" name="nis" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br><br>


        <label>Nilai:</label><br>
        <input type="number" name="nilai" required><br><br>

        <input type="submit" name="submit" value="Kirim">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $jurusan = $_POST['jurusan'];
        $nilai = $_POST['nilai'];

        echo "<h3>Hasil Penilaian</h3>";
        echo "Nis: $nis<br>";
        echo "Nama: $nama<br>";
        echo "Kelas: $kelas<br>";
        echo "Jurusan: $jurusan<br>";
        echo "Nilai: $nilai<br>";

        if ($nilai >= 75) {
            echo "<strong>Status: Lulus ✅</strong>";
        } else {
            echo "<strong>Status: Remidi ❌</strong>";
        }
    }
    ?>
</body>
</html>