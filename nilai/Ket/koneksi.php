<?php
$koneksi = mysqli_connect("localhost", "root", "", "skull");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
