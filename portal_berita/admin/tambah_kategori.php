<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
    <h3>Tambah Kategori</h3>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control" required>
        </div>

        <button type="submit" name="simpan" style="background: #064f03;" class="btn btn-primary">Simpan</button>
		<a href="index.php?menu=kategori" style="background: #a9ac05;" class="btn btn-secondary">Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];

        $file = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "uploads/".$file);

        mysqli_query($conn, "INSERT INTO kategori (nama_kategori, gambar) VALUES ('$nama','$file')");

        header("Location: index.php?menu=kategori");
    }
    ?>
</div>

</body>
</html>