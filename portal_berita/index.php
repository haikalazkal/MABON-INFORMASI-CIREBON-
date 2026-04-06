<?php
$conn = mysqli_connect("localhost", "root", "", "mabon");

$kategori_data = mysqli_query($conn, "SELECT * FROM kategori");

$berita_utama = mysqli_query($conn, "
    SELECT * FROM artikel 
    WHERE status='publish' 
    ORDER BY id_artikel DESC LIMIT 1
");
$utama = mysqli_fetch_assoc($berita_utama);

$trending = mysqli_query($conn, "
    SELECT * FROM artikel 
    WHERE status='publish' 
    ORDER BY views DESC LIMIT 6
");

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if($kategori != ''){
    $berita = mysqli_query($conn, "
        SELECT * FROM artikel 
        WHERE status='publish' AND id_kategori='$kategori'
        ORDER BY id_artikel DESC
    ");
} else {
    $berita = mysqli_query($conn, "
        SELECT * FROM artikel 
        WHERE status='publish'
        ORDER BY id_artikel DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Berita</title>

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
<div class="navbar-top">
    <div class="container d-flex justify-content-between align-items-center">
        
        <form class="d-flex w-50">
            <input class="form-control" placeholder="Cari berita...">
        </form>
       <div class="logo d-flex align-items-center">
    <img src="aset/logo_mabon.png" alt="logo_mabon"  style="height: 40px; width: auto; margin-right: 12px; object-fit: contain;">
    <span style="font-size: 22px; font-weight: bold;">MABON (INFORMASI CIREBON)</span>
</div>
    </div>
</div>


</div>
<div class="menu-bar">
    <div class="container">
        <?php while($k = mysqli_fetch_assoc($kategori_data)){ ?>
            <a href="?kategori=<?= $k['id_kategori']; ?>"
               class="<?= ($kategori == $k['id_kategori']) ? 'active' : '' ?>">
               <?= $k['nama_kategori']; ?>
            </a>
        <?php } ?>
    </div>
</div>

<div class="container">
    <div class="trending">
        <span>TRENDING :</span>
        <?php while($t = mysqli_fetch_assoc($trending)){ ?>
            <a href="baca_selengkapnya.php?id=<?= $t['id_artikel']; ?>" class="trend-link">
                <?= substr($t['judul'],0,40); ?>...
            </a> |
        <?php } ?>
    </div>
</div>

<div class="container mt-3">
<div class="row">

<div class="col-lg-8">
<?php if($utama){ ?>
<div class="card hero shadow mb-3">
    <img src="admin/uploads/<?= $utama['gambar']; ?>">
    <div class="p-3">
        <h4><?= $utama['judul']; ?></h4>
        <p><?= substr($utama['isi'],0,150); ?>...</p>
        <a href="baca_selengkapnya.php?id=<?= $utama['id_artikel']; ?>" class="btn btn-primary">
            Baca Selengkapnya
        </a>
    </div>
</div>
<?php } ?>

<div class="row g-3">
<?php while($b = mysqli_fetch_assoc($berita)){ ?>
<div class="col-6 col-md-6">
    <div class="card shadow h-100">
        <img src="admin/uploads/<?= $b['gambar']; ?>" class="img-card">
        <div class="card-body">
            <h6><?= $b['judul']; ?></h6>
            <p><?= substr($b['isi'],0,70); ?>...</p>
            <a href="baca_selengkapnya.php?id=<?= $b['id_artikel']; ?>" class="btn btn-sm btn-primary">
                Baca
            </a>
        </div>
    </div>
</div>
<?php } ?>
</div>

</div>

<div class="col-lg-4 mt-3 mt-lg-0">

<!-- Berita Populer-->
<div class="card shadow p-3", style="background: #1E90FF" >
    <h5 class = "text-left mb-4" style="color: #fafafb;"> Berita Populer </h5>
    <?php
    $pop = mysqli_query($conn, "
        SELECT * FROM artikel 
        WHERE status='publish'
        ORDER BY views DESC LIMIT 5
    ");
    $no = 1;
    while($p = mysqli_fetch_assoc($pop)){
    ?>

    <div class="populer-item d-flex">
        <div style="width:25px; color: #fafafb; font-weight:bold;">
            <?= $no++; ?>.
        </div>

        <div>
            <a href="baca_selengkapnya.php?id=<?= $p['id_artikel']; ?>" 
               style="text-decoration:none; color: #fafafb;">
                <?= $p['judul']; ?>
            </a>
        </div>
    </div>

    <?php } ?>
</div>

<!-- 🆕 BERITA TERBARU -->
<div class="card shadow p-3 mt-3" style="background: #1E90FF">
    <h6 class= "text-left mb-1" style="color: #fafafb;"> Berita Terbaru</h6>

    <?php
    $baru = mysqli_query($conn, "
        SELECT * FROM artikel 
        WHERE status='publish'
        ORDER BY id_artikel DESC LIMIT 5
    ");
    while($b = mysqli_fetch_assoc($baru)){
    ?>

    <div class="mb-2">
        <a href="baca_selengkapnya.php?id=<?= $b['id_artikel']; ?>" 
           style="text-decoration:none; color : #fafafb;">
            <?= substr($b['judul'],0,40); ?>...
        </a>
    </div>

    <?php } ?>
</div>

<!-- 📂 KATEGORI -->
<div class="card shadow p-3 mt-3" style="background: #1E90FF">
    <h6 class= "text-left mb-1" style="color: #fafafb;"> Kategori</h6>

    <?php
    $kat = mysqli_query($conn, "SELECT * FROM kategori");
    while($k = mysqli_fetch_assoc($kat)){
    ?>

    <div>
        <a href="?kategori=<?= $k['id_kategori']; ?>" 
           style="text-decoration:none; color: #fafafb;">
            <?= $k['nama_kategori']; ?>
        </a>
    </div>

    <?php } ?>
</div>

<!-- ℹ️ TENTANG -->
<div class="card shadow p-3 mt-3" style="background: #1E90FF">
    <h6 class= "text-left mb-1" style="color: #fafafb;"> Tentang</h6>
    <p style="font-size:14px; color: #fafafb;">
        MABON (INFORMASI CIREBON) adalah website berita dan informasi seputar kota cirebon yang menyajikan informasi terbaru, 
        terupdate, dan terpercaya setiap hari.
    </p>
</div>

</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>