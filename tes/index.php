<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SMK Company Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Selamat Datang di SMK ABC</h1>

<h2>Guru Kami</h2>
<?php
$sql = "SELECT * FROM guru";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
    echo "<div>";
    echo "<img src='images/".$row['foto']."' width='100'>";
    echo "<h3>".$row['nama']."</h3>";
    echo "<p>".$row['mata_pelajaran']."</p>";
    echo "</div>";
}
?>

<h2>Program Keahlian</h2>
<?php
$sql = "SELECT * FROM program_keahlian";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
    echo "<div>";
    echo "<h3>".$row['nama_program']."</h3>";
    echo "<p>".$row['deskripsi']."</p>";
    echo "</div>";
}
?>
</body>
</html>
