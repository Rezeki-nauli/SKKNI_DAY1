<?php
include 'koneksi.php';

$id     = $_POST['id_mhs'];
$nim    = $_POST['nim'];
$nama   = $_POST['nama'];
$jk     = $_POST['jenis_kelamin'];
$jurusan= $_POST['jurusan'];

$query = "UPDATE mahasiswa SET 
            nim='$nim',
            nama='$nama',
            jenis_kelamin='$jk',
            jurusan='$jurusan'
          WHERE id_mhs='$id'";

mysqli_query($koneksi, $query);

header("location:index.php");
?>
