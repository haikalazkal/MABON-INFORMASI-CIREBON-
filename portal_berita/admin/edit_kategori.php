<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
    <h3>Edit Kategori</h3>

    <form action="update_kategori.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id" value="<?= $data['id_kategori']; ?>">

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" value="<?= $data['nama_kategori']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control">
            <br>
            <img src="uploads/<?= $data['gambar']; ?>" width="100">
        </div>

        <button type="submit" style="background: #064f03;"class="btn btn-secondary">Update</button>
		<a href="index.php?menu=kategori" style="background: #a9ac05;" class="btn btn-secondary">Kembali</a>
    </form>

</div>

</body>
</html>