<?php
include 'db.php';
$sql = "SELECT * FROM guru";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<div>";
    echo "<img src='images/".$row['foto']."' width='100'>";
    echo "<h3>".$row['nama']."</h3>";
    echo "<p>Mata Pelajaran: ".$row['mata_pelajaran']."</p>";
    echo "</div>";
}
?>
