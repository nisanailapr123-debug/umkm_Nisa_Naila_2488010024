<footer class="mt-5">
    <div class="container-fluid text-white pt-5 pb-3"
         style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">

        <div class="container">
            <div class="row">

                <!-- Brand -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">
                        🛒 UMKM SHOP ADMIN
                    </h5>

                    <p class="small mb-0">
                        Sistem manajemen produk, staf, dan laporan penjualan
                        untuk mendukung pengelolaan UMKM yang lebih efektif dan modern.
                    </p>
                </div>

                <!-- Menu -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">
                        Menu Utama
                    </h5>

                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="index.php"
                               class="text-white text-decoration-none">
                               Dashboard
                            </a>
                        </li>

                        <li class="mb-2">
                            <a href="index.php?menu=produk"
                               class="text-white text-decoration-none">
                               Produk
                            </a>
                        </li>

                        <li class="mb-2">
                            <a href="index.php?menu=staf"
                               class="text-white text-decoration-none">
                               Staf
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Laporan -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">
                        Laporan
                    </h5>

                    <ul class="list-unstyled">

                        <li class="mb-2">
                            <a href="index.php?menu=laporan_penjualan"
                               class="text-white text-decoration-none">
                               Laporan Penjualan
                            </a>
                        </li>

                        <li class="mb-2">
                            <a href="index.php?menu=laporan_produk"
                               class="text-white text-decoration-none">
                               Laporan Produk
                            </a>
                        </li>

                        <li class="mb-2">
                            <a href="logout.php"
                               class="text-warning text-decoration-none fw-bold">
                               Logout
                            </a>
                        </li>

                    </ul>
                </div>

            </div>

            <hr style="background:rgba(255,255,255,.3);">

            <div class="text-center small">
                © <?php echo date('Y'); ?>
                UMKM Shop Admin Panel.
                All Rights Reserved.
            </div>

        </div>
    </div>
</footer>