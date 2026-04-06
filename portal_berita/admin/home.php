<div class="container mt-4">


    <div class="row">

        <!-- Card Artikel -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Berita</h5>
                <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel");
                $d = mysqli_fetch_assoc($q);
                ?>
                <h2><?= $d['total']; ?></h2>
            </div>
        </div>

        <!-- Card Kategori -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Kategori</h5>
                <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori");
                $d = mysqli_fetch_assoc($q);
                ?>
                <h2><?= $d['total']; ?></h2>
            </div>
        </div>

        <!-- Card Trending -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Berita Populer</h5>
                <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE views > 50");
                $d = mysqli_fetch_assoc($q);
                ?>
                <h2><?= $d['total']; ?></h2>
            </div>
        </div>
		
		<!-- Info -->
    <div class="card mt-4 p-4 shadow">
        <h5>Hallo <?= $_SESSION['username']; ?> Selamat Daatang👋</h5>
        <p> Laman ini adalah dashboard admin portal berita. Kamu bisa mengelola artikel, kategori dan manajemen berita.</p>
    </div>

</div>

    </div>