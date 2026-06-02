<?php
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

// hitung data
$total_staf = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM staf"));
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk")); // pastikan tabel ada
?>

<div class="container mt-5">

    <div class="card card-custom p-4 text-center">
        <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?> 👋</h2>
        <p class="text-muted">Ini adalah halaman dashboard admin</p>
    </div>

    <!-- INFO CARDS -->
    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card card-custom p-3 text-center">
                <h5>Total Produk</h5>
                <h3>10</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 text-center">
                <h5>Total Staf</h5>
                <h3>5</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 text-center">
                <h5>Total Penjualan</h5>
                <h3>20</h3>
            </div>
        </div>

    </div>

</div>
