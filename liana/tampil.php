<?php
$koneksi = new mysqli("localhost", "root", "", "db_lin");
$data = $koneksi->query("SELECT * FROM nilai_siswa");

echo "<table border='1'>
<tr><th>Nama</th><th>Kelas</th><th>Nilai</th><th>Status</th></tr>";

while ($row = $data->fetch_assoc()) {
  echo "<tr>
    <td>{$row['nama']}</td>
    <td>{$row['kelas']}</td>
    <td>{$row['nilai']}</td>
    <td>{$row['status']}</td>
  </tr>";
}
echo "</table>";
?>