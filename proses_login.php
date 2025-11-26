<?php
session_start();
include 'koneksi.php';

$nim = $_POST['nim'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE nim='$nim'");
$data  = mysqli_fetch_assoc($query);

if ($data) {

    if ($password == $data['password']) {

        // set session
        $_SESSION['login'] = true;
        $_SESSION['nim'] = $data['nim'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: index.php");
        exit;
    }
}

// jika login gagal
echo "<script>
        alert('NIM atau Password salah!');
        window.location='login.php';
      </script>";
?>
