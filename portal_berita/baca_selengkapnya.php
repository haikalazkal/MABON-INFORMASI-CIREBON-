<?php
$conn = mysqli_connect("localhost", "root", "", "mabon");

// kategori
$kategori_data = mysqli_query($conn, "SELECT * FROM kategori");

$id = $_GET['id'];

// tambah views
mysqli_query($conn, "UPDATE artikel SET views = views + 1 WHERE id_artikel='$id'");

// detail berita + kategori
$data = mysqli_query($conn, "
    SELECT artikel.*, kategori.nama_kategori 
    FROM artikel 
    LEFT JOIN kategori ON artikel.id_kategori = kategori.id_kategori
    WHERE id_artikel='$id'
");
$d = mysqli_fetch_assoc($data);

// 🔥 FIX SHARE
$url = "http://localhost/portal_berita/baca_selengkapnya.php?id=" . $id;
$judul = urlencode($d['judul']);

// populer
$populer = mysqli_query($conn, "
    SELECT * FROM artikel 
    WHERE status='publish'
    ORDER BY views DESC LIMIT 5
");

// auto next
$next = mysqli_query($conn, "
    SELECT * FROM artikel 
    WHERE id_artikel > '$id' 
    AND status='publish'
    ORDER BY id_artikel ASC 
    LIMIT 1
");
$n = mysqli_fetch_assoc($next);

// fallback
if(!$n){
    $next = mysqli_query($conn, "
        SELECT * FROM artikel 
        WHERE status='publish'
        ORDER BY id_artikel ASC 
        LIMIT 1
    ");
    $n = mysqli_fetch_assoc($next);
}

$current_kategori = $d['id_kategori'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $d['judul']; ?></title>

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
<div class="navbar-top">
    <div class="container d-flex justify-content-between align-items-center">
        
        <form class="d-flex w-50">
            <input class="form-control" placeholder="Cari berita...">
        </form>
        <div class="logo">MABON (INFORMASI CIREBON)</div>
    </div>
</div>


<div class="container mt-4">
<div class="row">

<div class="col-lg-8">

<div class="card p-4 shadow">

<!-- BREADCRUMB -->
<nav style="font-size:14px; margin-bottom:10px;">
    <a href="index.php" style="color: #4facfe;">Home</a> >
    <a href="index.php?kategori=<?= $d['id_kategori']; ?>" style="color:#4facfe;">
        <?= $d['nama_kategori']; ?>
    </a> >
    <span><?= substr($d['judul'],0,40); ?>...</span>
</nav>

<div class="judul mb-2">
    <?= $d['judul']; ?>
</div>

<!-- 🔥 SHARE -->
<div class="mb-3">
    <b>Bagikan:</b><br>

    <a href="https://wa.me/628989782522" target="_blank" class="btn btn-success btn-sm">WhatsApp</a>

    <a href="https://instagram.com/azkalaz_kya" target="_blank" class="btn btn-danger btn-sm" style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); border:none;">Instagram</a>

    <a href="https://facebook.com/haikal.askal" target="_blank" class="btn btn-primary btn-sm">Facebook</a>
    <button onclick="copyLink()" class="btn btn-secondary btn-sm">Copy Link</button>
</div>

<div class="meta mb-3">
    🗓 <?= isset($d['tanggal']) ? date('d M Y', strtotime($d['tanggal'])) : '-'; ?> |
    👁 <?= $d['views']; ?> views
</div>

<img src="admin/uploads/<?= $d['gambar']; ?>" class="img-detail mb-3">

<div class="isi">
    <?= nl2br($d['isi']); ?>
</div>

<?php if($n){ ?>
<div class="card mt-4 shadow p-3 next-article">
    <small class="text-muted">Berita Selanjutnya</small>

    <div class="d-flex align-items-center mt-2">
        <img src="admin/uploads/<?= $n['gambar']; ?>" width="80">
        <div class="ms-2">
            <a href="baca_selengkapnya.php?id=<?= $n['id_artikel']; ?>" class="next-link">
                <?= $n['judul']; ?>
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
<!-- 🔥 FIX COPY LINK -->
<script>
function copyLink(){
    var copyText = document.createElement("input");
    copyText.value = "<?= $url ?>";
    document.body.appendChild(copyText);
    copyText.select();
    document.execCommand("copy");
    document.body.removeChild(copyText);

    alert("Link berhasil disalin!");
}
</script>

</body>
</html>