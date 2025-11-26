<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include 'koneksi.php';

$id = $_GET['id_mhs'];   // ambil id sesuai link index
$mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mhs = '$id'");
$row = mysqli_fetch_array($mahasiswa);

// daftar jurusan
$jurusan = array('TEKNIK INFORMATIKA', 'TEKNIK ELEKTRO', 'REKAMEDIS');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <style>
        body {font-family: Arial; background:#f7f7f7; padding:20px;}
        .form-container {
            width: 400px; margin:auto; background:white;
            padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input, select {
            width:100%; padding:8px; margin-bottom:10px;
            border:1px solid #ccc; border-radius:5px;
        }
        button {
            padding:10px; width:100%; background: #007bff;
            color:white; border:0; border-radius:5px;
        }
    </style>
</head>

<body>
<div class="form-container">
    <h2>Edit Mahasiswa</h2>

    <form action="update.php" method="post">
        
        <input type="hidden" name="id_mhs" value="<?php echo $row['id_mhs']; ?>">

        <label>NIM</label>
        <input type="text" name="nim" value="<?php echo $row['nim']; ?>">

        <label>Nama</label>
        <input type="text" name="nama" value="<?php echo $row['nama']; ?>">

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="L" <?php if($row['jenis_kelamin']=='L') echo 'selected'; ?>>Laki-Laki</option>
            <option value="P" <?php if($row['jenis_kelamin']=='P') echo 'selected'; ?>>Perempuan</option>
        </select>

        <label>Jurusan</label>
        <select name="jurusan">
            <?php foreach($jurusan as $j){ ?>
                <option value="<?php echo $j; ?>" 
                    <?php if($row['jurusan'] == $j) echo "selected"; ?>>
                    <?php echo $j; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
