<?php
include 'koneksi.php';
$id = $_GET['id'];

// Ambil nama file gambar dulu sebelum dihapus datanya
$data = mysqli_query($koneksi, "SELECT gambar FROM tb_perpustakaan WHERE id='$id'");
$d = mysqli_fetch_array($data);
$gambar = $d['gambar'];

// Hapus file fisik di folder img
if(file_exists('img/'.$gambar) && $gambar != ""){
    unlink('img/'.$gambar);
}

// Hapus data di database
mysqli_query($koneksi, "DELETE FROM tb_perpustakaan WHERE id='$id'");

header("location:index.php");
?>