<?php
include 'koneksi.php';

$id = $_GET['id_mhs'];

$query = "DELETE FROM mahasiswa WHERE id_mhs='$id'";
mysqli_query($koneksi, $query);

header("location:index.php");
?>
