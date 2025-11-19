<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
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

<h2>Form Input Siswa</h2>
<form method="POST" action="simpan.php">
    <label>Nis:</label><br>
    <input type="number" name="nis"><br>
    <label>Nama:</label><br>
    <input type="text" name="nama"><br>
    <label>Kelas:</label><br>
    <input type="text" name="kelas"><br>
    <label>Jurusan:</label><br>
    <input type="text" name="jurusan"><br>
    <label>Nilai1:</label><br>
    <input type="number" name="nilai1"><br>
    <label>Nilai2:</label><br>
    <input type="number" name="nilai2"><br>
    <label>Nilai3:</label><br>
    <input type="number" name="nilai3"><br>
    <label>Nilai4:</label><br>
    <input type="number" name="nilai4"><br>
    <label>Status:</label><br>
    <input type="text" name="status"><br><br>
    <input type="submit" value="Simpan">
</form>

<h2>Data Siswa</h2>
<table>
    <tr>
        <th>Nis</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Nilai1</th>
        <th>Nilai2</th>
        <th>Nilai3</th>
        <th>Nilai4</th>
        <th>Jumlah</th>
        <th>Rata</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM siswa");
    while ($d = mysqli_fetch_array($data)) {
        echo "<tr>
            <td>{$d['nis']}</td>
            <td>{$d['nama']}</td>
            <td>{$d['kelas']}</td>
            <td>{$d['jurusan']}</td>
            <td>{$d['nilai1']}</td>
            <td>{$d['nilai2']}</td>
            <td>{$d['nilai3']}</td>
            <td>{$d['nilai4']}</td>
            <td>{$d['jumlah']}</td>
            <td>{$d['rata']}</td>
            <td>{$d['status']}</td>
            <td>
                <a href='edit.php?id={$d['id']}'>Edit</a> |
                <a href='hapus.php?id={$d['id']}' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>
