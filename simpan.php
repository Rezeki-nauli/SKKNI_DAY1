<?php
include 'koneksi.php';

$nim            = $_POST['nim'];
$nama           = $_POST['nama'];
$jurusan        = $_POST['jurusan'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$matakuliah     = $_POST['matakuliah']; // Tambahkan ini sesuai tabel

$query = "INSERT INTO mahasiswa 
            (nim, nama, jurusan, jenis_kelamin, matakuliah)
          VALUES 
            ('$nim', '$nama', '$jurusan', '$jenis_kelamin', '$matakuliah')";

if (mysqli_query($koneksi, $query)) {
    echo "
        <script>
            alert('Data berhasil disimpan!');
            window.location='index.php';
        </script>
    ";
} else {
    echo 'Gagal menyimpan data: ' . mysqli_error($koneksi);
}
?>
