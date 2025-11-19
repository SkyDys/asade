<?php
require "db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM komentar WHERE id=$id");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $teks = $_POST['teks_komentar'];

    $stmt = $conn->prepare("UPDATE komentar SET teks=? WHERE id=?");
    $stmt->bind_param("si", $teks, $id);
    $stmt->execute();

    header("Location: index.php?status=edit");
    exit;
}
?>

<form method="POST" style="padding:20px;">
    <textarea name="teks_komentar" class="form-control" rows="5"><?php echo $data['teks']; ?></textarea>
    <button class="btn btn-primary mt-3">Update</button>
</form>
