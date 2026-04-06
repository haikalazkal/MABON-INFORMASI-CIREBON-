 <footer class="mt-5 text-white" style="font-size: 0.85rem;"> <div style="background: #000080;">
        <div class="container py-4">
            <div class="row">

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">MABON (INFORMASI CIREBON)</h6>
                    <p class="text-light" style="font-size: 0.8rem;">
                        Akses informasi dan berita terbaru di Kota Cirebon dengan cepat dan terpercaya.
                    </p>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Alamat Kami</h6>
                    <p class="mb-2" style="font-size: 0.8rem;">
                        Palimanan
                        Kabupaten Cirebon, Jawa Barat
                    </p>
                    <a href="https://www.google.com/maps/place/Sanggar+tari+karang+kamulyan/@-6.7111083,108.4351594,122m/data=!3m1!1e3!4m15!1m8!3m7!1s0x2e6ee071e3a1c3f1:0x892b7e7c6290b50c!2sPalimanan,+Kec.+Palimanan,+Kabupaten+Cirebon,+Jawa+Barat!3b1!8m2!3d-6.7080091!4d108.433197!16s%2Fg%2F1225qd9w!3m5!1s0x2e6ee1ad1e52c0a9:0xfce23736828dd86f!8m2!3d-6.7112525!4d108.4353292!16s%2Fg%2F11y1zshbr4?entry=ttu&g_ep=EgoyMDI2MDQwMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="btn btn-sm btn-outline-light" style="font-size: 0.7rem;">
                        Buka Maps
                    </a>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Pilihan Menu</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="kategori.php" class="text-white text-decoration-none">Kategori</a></li>
                        <li><a href="trending.php" class="text-white text-decoration-none">Trending</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold">Akun</h6>
                    <ul class="list-unstyled">
                        <?php if (isset($_SESSION['login'])) { ?>
                            <li><a href="dashboard.php" class="text-white text-decoration-none">Dashboard</a></li>
                            <li><a href="logout.php" class="text-white text-decoration-none">Logout</a></li>
                        <?php } else { ?>
                            <li><a href="login.php" class="text-white text-decoration-none">Login Admin</a></li>
                        <?php } ?>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <div class="text-center py-2" style="background: #111; font-size: 0.75rem;">
        <span>© <?= date('Y'); ?> Haikal Azkal Azkiya | All Rights Reserved</span>
    </div>

</footer>