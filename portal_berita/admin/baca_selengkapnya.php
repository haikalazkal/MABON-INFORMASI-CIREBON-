<?php
include "koneksi.php";

$id = $_GET['id'];

// tambah views otomatis
mysqli_query($conn, "UPDATE artikel SET views = views + 1 WHERE id_artikel='$id'");

// ambil data artikel
$query = mysqli_query($conn, "
SELECT artikel.*, kategori.nama_kategori 
FROM artikel 
LEFT JOIN kategori ON artikel.id_kategori = kategori.id_kategori
WHERE id_artikel='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $data['judul']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background: #fafafb; }

/* NAVBAR */
.navbar-top{
    background : #000080;
;
    color:white;
    padding:12px;
}
.logo{ font-size:22px; font-weight:bold; }

/* MENU */
.menu-bar{
    background: #1E90FF;
    overflow-x:auto;
    white-space:nowrap;
}
.menu-bar a{
    color:white;
    display:inline-block;
    padding:10px 15px;
    text-decoration:none;
    font-size:16px;
}
.menu-bar a.active{
    color: #000080;
    font-weight:bold;
}

/* TRENDING */
.trending{
    background: white;
    padding:10px;
    border-radius:10px;
    margin-top:10px;
    font-size:14px;
}
.trending span{ color: #b30a0a; font-weight:bold; }

.trend-link{
    text-decoration:none;
    color: #333;
    margin-right:8px;
}
.trend-link:hover{
    color: #000080;
    text-decoration:underline;
}

/* HERO */
.hero img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:15px;
}

/* CARD */
.card{
    border:none;
    border-radius:15px;
    transition:0.3s;
}
.card:hover{ transform:scale(1.02); }

.img-card{
    height:160px;
    object-fit:cover;
    border-radius:15px 15px 0 0;
}

/* TERPOPULER */
.populer-item{
    border-bottom:1px solid #eee;
    padding:10px 0;
}
.populer-item:last-child{ border:none; }

.populer-item a:hover{
    color:#ff4d6d;
}

/* MOBILE */
@media(max-width:768px){
    .hero img{ height:200px; }
}


</style>
</head>

<body>



<!-- 📰 CONTENT -->
<div class="container mt-4">

<a href="index.php?menu=trending" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card shadow p-4">

    <h2><?= $data['judul']; ?></h2>

    <div class="mb-2 text-muted">
        Kategori: <b><?= $data['nama_kategori']; ?></b> | 
        👁 <?= $data['views']; ?> views
    </div>

    <img src="uploads/<?= $data['gambar']; ?>" class="img-detail mb-3">

    <p style="text-align: justify;">
        <?= nl2br($data['isi']); ?>
    </p>

</div>
</div>


</body>
</html>