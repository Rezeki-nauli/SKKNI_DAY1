<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM tb_perpustakaan WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $foto_lama = $_POST['foto_lama']; // Nama file lama

    // Cek apakah user pilih file baru
    if ($_FILES['foto']['name'] != "") {
        $rand = rand();
        $ekstensi =  array('png','jpg','jpeg','gif');
        $filename = $_FILES['foto']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if(!in_array($ext,$ekstensi) ) {
            echo "<script>alert('Ekstensi tidak valid');</script>";
            return false;
        } else {
            // Hapus foto lama jika ada
            if(file_exists('img/'.$foto_lama) && $foto_lama != ''){
                unlink('img/'.$foto_lama);
            }

            $xx = $rand.'_'.$filename;
            move_uploaded_file($_FILES['foto']['tmp_name'], 'img/'.$xx);
            $nama_gambar = $xx;
        }
    } else {
        // Jika tidak upload baru, pakai nama lama
        $nama_gambar = $foto_lama;
    }

    $query = "UPDATE tb_perpustakaan SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit', tahun='$tahun', gambar='$nama_gambar' WHERE id='$id'";
    mysqli_query($koneksi, $query);
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container"><span class="navbar-brand h1 mb-0">✏️ Edit Data Buku</span></div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="foto_lama" value="<?php echo $d['gambar']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="<?php echo $d['judul']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" value="<?php echo $d['pengarang']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?php echo $d['penerbit']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-control" value="<?php echo $d['tahun']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Cover Saat Ini</label><br>
                            <img src="img/<?php echo $d['gambar']; ?>" width="100" class="mb-2 border">
                            <br>
                            <label class="form-label text-muted small">Ganti Cover (Biarkan kosong jika tidak ingin ganti)</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container"><span class="navbar-brand h1 mb-0">✏️ Edit Data Buku</span></div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="foto_lama" value="<?php echo $d['gambar']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="<?php echo $d['judul']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" value="<?php echo $d['pengarang']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?php echo $d['penerbit']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-control" value="<?php echo $d['tahun']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Cover Saat Ini</label><br>
                            <img src="img/<?php echo $d['gambar']; ?>" width="100" class="mb-2 border">
                            <br>
                            <label class="form-label text-muted small">Ganti Cover (Biarkan kosong jika tidak ingin ganti)</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>