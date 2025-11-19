<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ok";
$koneksi = mysqli_connect($host, $user, $pass, $db) or die("koneksi gagal");

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
