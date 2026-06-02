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
    background:#f4f6f9;
}

/* Navbar sama seperti index */
.navbar{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    box-shadow:0 2px 15px rgba(0,0,0,.08);
}

/* Card Dashboard */
.card-custom{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.card-custom:hover{
    transform:translateY(-5px);
}

/* Menu Navbar */
.nav-link{
    color:white !important;
    font-weight:500;
    transition:.3s;
}

.nav-link:hover{
    color:#dbeafe !important;
}

/* Menu aktif */
.nav-link.active{
    color:#ffffff !important;
    font-weight:bold;
}

/* Dropdown */
.dropdown-menu{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.dropdown-item{
    padding:10px 15px;
}

.dropdown-item:hover{
    background:#dbeafe;
    color:#2563eb;
}

/* Tombol Logout */
.text-warning{
    color:#facc15 !important;
    font-weight:600;
}

.text-warning:hover{
    color:#fde047 !important;
}

/* Container isi */
.container-custom{
    padding:20px;
}

/* Judul */
h1,h2,h3,h4,h5{
    color:#1e293b;
    font-weight:700;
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
          <a class="nav-link" href="index.php?menu=staf">Staf</a>
        </li>

        <!-- DROPDOWN LAPORAN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="laporanDropdown" role="button" data-bs-toggle="dropdown">
            Laporan
          </a>
          <ul class="dropdown-menu">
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