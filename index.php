<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn-tambah {
            display: inline-block;
            background: #28a745;
            padding: 10px 15px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #007bff;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        a.btn-edit {
            background: #28a745;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }
        a.btn-delete {
            background: #dc3545;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }
        a:hover {
            opacity: .8;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>List Mahasiswa</h2>

    <!-- MENU LOGOUT -->
    <div style="text-align:right; margin-bottom:15px;">
        <a href="logout.php" 
           style="padding:8px 15px; background:#dc3545; color:white; text-decoration:none; border-radius:5px;">
           Logout
        </a>
    </div>

    <a href="input.php" class="btn-tambah">+ Tambah Mahasiswa</a>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Jurusan</th>
            <th>Action</th>
        </tr>

        <?php
        include 'koneksi.php';
        $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        $no = 1;

        foreach ($result as $row) {
            $jk = ($row['jenis_kelamin'] == "P") ? "Perempuan" : "Laki-Laki";

            echo "
            <tr>
                <td>$no</td>
                <td>{$row['nim']}</td>
                <td>{$row['nama']}</td>
                <td>$jk</td>
                <td>{$row['jurusan']}</td>
                <td>
                    <a class='btn-edit' href='form_edit.php?id_mhs={$row['id_mhs']}'>Edit</a>
                    <a class='btn-delete' href='delete.php?id_mhs={$row['id_mhs']}' 
                       onclick=\"return confirm('Yakin mau hapus?')\">Delete</a>
                </td>
            </tr>
            ";
            $no++;
        }
        ?>
    </table>
</div>
</body>
</html>
