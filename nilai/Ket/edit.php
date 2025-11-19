<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: lightblue;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #007bff, #00c4cc);
            color: white;
            padding: 20px 40px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #444;
            margin-top: 30px;
        }

        /* ===== Form Style ===== */
        form {
            background-color: #fff;
            padding: 25px;
            margin: 20px auto;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.2s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: bold;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }


        table {
            width: 50%;
            margin: 30px auto;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: lightgrey;
        }

        tr:hover {
            background-color: lightblue;
        }


        a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .aksi a {
            margin: 0 5px;
            padding: 5px 10px;
            border-radius: 6px;
            color: white;
            background-color: #28a745;
            transition: 0.3s;
        }

        .aksi a:hover {
            opacity: 0.85;
        }

        .aksi a.delete {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<h2>Edit Data Siswa</h2>

<form method="POST" action="update.php">
    <label for="nis">Nis:</label>
    <input type="number" name="nis" value="<?= htmlspecialchars($d['nis']) ?>">


    <input type="hidden" name="id" value="<?= htmlspecialchars($d['id']) ?>">

    <label for="nama">Nama:</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($d['nama']) ?>">

    <label for="kelas">Kelas:</label>
    <input type="text" name="kelas" value="<?= htmlspecialchars($d['kelas']) ?>">

    <label for="jurusan">Jurusan:</label>
    <input type="text" name="jurusan" value="<?= htmlspecialchars($d['jurusan']) ?>">


    <label for="nilai1">Nilai:</label>
    <input type="number" name="nilai1" value="<?= htmlspecialchars($d['nilai1']) ?>">

    <label for="nilai2">Nilai:</label>
    <input type="number" name="nilai2" value="<?= htmlspecialchars($d['nilai2']) ?>">

    <label for="nilai3">Nilai:</label>
    <input type="number" name="nilai3" value="<?= htmlspecialchars($d['nilai3']) ?>">

    <label for="nilai4">Nilai:</label>
    <input type="number" name="nilai4" value="<?= htmlspecialchars($d['nilai4']) ?>">


    <label for="status">Status:</label>
    <input type="text" name="status" value="<?= htmlspecialchars($d['status']) ?>" readonly>

    <input type="submit" value="Update">
</form>

<a href="index.php">← Kembali ke Data Siswa</a>

</body>
</html>
