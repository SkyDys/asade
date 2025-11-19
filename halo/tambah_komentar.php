<?php
require "db.php";
session_start();

$user_id  = $_POST['user_id'];
$username = $_POST['username'];
$teks     = $_POST['teks_komentar'];

$stmt = $conn->prepare("INSERT INTO komentar (user_id, username, teks) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $username, $teks);
$stmt->execute();

header("Location: index.php?status=sukses");
exit;
?>
