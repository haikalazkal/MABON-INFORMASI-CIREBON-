<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ambil berita paling populer (views tertinggi)
$query = mysqli_query($conn, "
SELECT artikel.*, kategori.nama_kategori 
FROM artikel
LEFT JOIN kategori ON artikel.id_kategori = kategori.id_kategori
WHERE status='publish'
ORDER BY views DESC
LIMIT 6
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Trending / Populer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fa;
}

.card {
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.02);
}

.img-card {
    height: 180px;
    object-fit: cover;
    border-radius: 15px 15px 0 0;
}

.badge-views {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ff6ec4;
}
</style>
</head>

<body>

<div class="container mt-4">

<h3 class="mb-4">🔥 Berita Trending / Populer</h3>

<div class="row">

<?php while($row = mysqli_fetch_assoc($query)) { ?>
    
<div class="col-md-4 mb-4">
    <div class="card shadow">

        <div style="position:relative;">
            <img src="uploads/<?= $row['gambar']; ?>" class="img-card w-100">
            <span class="badge badge-views text-white">
                👁 <?= $row['views']; ?>
            </span>
        </div>

        <div class="card-body">
            <small class="text-muted"><?= $row['nama_kategori']; ?></small>

            <h5 class="mt-2"><?= $row['judul']; ?></h5>

            <p class="text-muted">
                <?= substr($row['isi'], 0, 80); ?>...
            </p>

            <a href="index.php?menu=baca_selengkapnya&id=<?= $row['id_artikel']; ?>" class="btn btn-primary btn-sm" style="background:#4facfe;border:none;">
                Baca Selengkapnya
            </a>
        </div>

    </div>
</div>

<?php } ?>

</div>

</div>

</body>
</html>