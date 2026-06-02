<?php

if(!isset($_SESSION['admin'])){
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#ffffff;
}

/* Navbar Biru */
.navbar{
    background:#0d6efd !important;
}

/* Card dashboard */
.card-custom{
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:#ffffff;
}

/* Hover menu */
.nav-link:hover{
    opacity:0.8;
}

/* Dropdown */
.dropdown-menu{
    border-radius:10px;
    border:none;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

.dropdown-item:hover{
    background:#e7f1ff;
    color:#0d6efd;
}

.card{
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:#ffffff;
}

.table-dark,
.table-dark th{
    background:#0d6efd !important;
    border-color:#0d6efd !important;
}

.table tbody tr:hover{
    background:#f0f7ff;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="index.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=produk">Produk</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=transaksimasuk">Transaksi Barang Masuk</a>
        </li>

        <!-- DROPDOWN LAPORAN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="laporanDropdown" role="button" data-bs-toggle="dropdown">
            Laporan
          </a>
          <ul class="dropdown-menu">
			<li><a class="dropdown-item" href="index.php?menu=laporan_pembelian">Laporan Pembelian</a></li>
            <li><a class="dropdown-item" href="index.php?menu=laporan_penjualan">Laporan Penjualan</a></li>
            <li><a class="dropdown-item" href="index.php?menu=laporan_produk">Laporan Produk</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning" href="logout.php">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<?php
include"menu.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<?php
include"footer.php";
?>

</body>
</html>