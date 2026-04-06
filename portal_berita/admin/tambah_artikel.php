<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Artikel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
<h3>Tambah Artikel</h3>

<form action="simpan_artikel.php" method="POST" enctype="multipart/form-data">

<input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>

<textarea name="isi" class="form-control mb-2" placeholder="Isi Berita" required></textarea>

<select name="kategori" class="form-control mb-2" required>
<option value="">-- Pilih Kategori --</option>
<?php
$kat = mysqli_query($conn, "SELECT * FROM kategori");
while($k = mysqli_fetch_assoc($kat)){
    echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
}
?>
</select>

<input type="file" name="gambar" class="form-control mb-2" required>

<select name="status" class="form-control mb-2">
<option value="publish">Publish</option>
<option value="draft">Draft</option>
</select>

<button type="submit" class="btn btn-primary" style="background: #064f03;">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];

    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    $namaBaru = time()."_".$file;
    move_uploaded_file($tmp, "uploads/".$namaBaru);

    mysqli_query($conn, "INSERT INTO artikel (judul, isi, gambar, id_kategori, status) 
    VALUES ('$judul','$isi','$namaBaru','$kategori','$status')");

    header("Location: index.php?menu=artikel.php");
}
?>
</div>
</body>
</html>