<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// ambil data artikel
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id_artikel='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Artikel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fa;
}

.card {
    border-radius: 15px;
}

.img-preview {
    width: 120px;
    height: 90px;
    object-fit: cover;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="container mt-4">
    <div class="card shadow p-4">

        <h4 class="mb-3">Edit Artikel</h4>

        <form action="update_artikel.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $data['id_artikel']; ?>">

            <!-- Judul -->
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" value="<?= $data['judul']; ?>" class="form-control" required>
            </div>

            <!-- Isi -->
            <div class="mb-3">
                <label class="form-label">Isi Berita</label>
                <textarea name="isi" rows="5" class="form-control" required><?= $data['isi']; ?></textarea>
            </div>

            <!-- Kategori -->
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control" required>
                    <?php
                    $kat = mysqli_query($conn, "SELECT * FROM kategori");
                    while($k = mysqli_fetch_assoc($kat)){
                        $selected = ($k['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                        echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Gambar -->
            <div class="mb-3">
                <label class="form-label">Gambar (opsional)</label>
                <input type="file" name="gambar" class="form-control">
                <div class="mt-2">
                    <img src="uploads/<?= $data['gambar']; ?>" class="img-preview">
                </div>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="publish" <?= $data['status']=='publish'?'selected':''; ?>>Publish</option>
                    <option value="draft" <?= $data['status']=='draft'?'selected':''; ?>>Draft</option>
                </select>
            </div>

            <!-- Button -->
            <div class="d-flex justify-content-between">
                <a href="index.php?menu=artikel" class="btn btn-secondary">← Kembali</a>
                <button type="submit" style="background: #064f03" class="btn btn-secondary">Update</button>
            </div>

        </form>

    </div>
</div>

</body>
</html>