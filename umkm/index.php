<?php
$conn = mysqli_connect("localhost", "root", "", "dbumkm");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UMKM Shop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

/* TOPBAR */
.topbar{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    text-align:center;
    padding:8px;
    font-weight:500;
}

/* NAVBAR */
.navbar{
    background:white;
    box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.navbar-brand{
    font-size:28px;
    font-weight:bold;
    color:#2563eb !important;
}

.search-box{
    border-radius:30px;
    border:2px solid #e5e7eb;
    padding:10px 20px;
}

.search-box:focus{
    border-color:#2563eb;
    box-shadow:none;
}

/* MENU */
.menu-card{
    background:white;
    border-radius:15px;
    padding:15px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
    transition:.3s;
}

.menu-card:hover{
    transform:translateY(-5px);
}

.menu-card img{
    width:45px;
}

.menu-card small{
    display:block;
    margin-top:8px;
    font-weight:600;
}

/* KATEGORI */
.category{
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.category-item{
    text-align:center;
}

.category-item img{
    width:70px;
    height:70px;
    border-radius:50%;
    border:3px solid #dbeafe;
}

.category-item small{
    display:block;
    margin-top:8px;
    font-weight:600;
}

/* PRODUK */
.section-title{
    font-size:22px;
    font-weight:bold;
    color:#1e293b;
}

.product-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    transition:.3s;
}

.product-card:hover{
    transform:translateY(-8px);
}

.product-card img{
    height:220px;
    object-fit:cover;
}

.price{
    color:#2563eb;
    font-weight:bold;
    font-size:18px;
}

.btn-detail{
    width:100%;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    padding:10px;
}

.btn-detail:hover{
    background:#1d4ed8;
}

.badge-hot{
    position:absolute;
    top:10px;
    left:10px;
    background:red;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

.footer{
    background:white;
    margin-top:50px;
    padding:20px;
    text-align:center;
    box-shadow:0 -2px 10px rgba(0,0,0,.05);
}

@media(max-width:576px){

.product-card img{
    height:150px;
}

.navbar-brand{
    font-size:22px;
}

}

</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    🛒 UMKM Marketplace | Produk Lokal Berkualitas
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg p-3">
<div class="container">

    <a class="navbar-brand">
        UMKM SHOP
    </a>

    <form method="GET" class="d-flex w-100 ms-3">
        <input
        type="search"
        name="cari"
        class="form-control search-box"
        placeholder="Cari produk UMKM..."
        value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
    </form>

</div>
</nav>

<!-- MENU -->
<div class="container mt-4">
<div class="row g-3">

<div class="col-3">
<div class="menu-card">
<img src="https://cdn-icons-png.flaticon.com/512/891/891462.png">
<small>Promo</small>
</div>
</div>

<div class="col-3">
<div class="menu-card">
<img src="https://cdn-icons-png.flaticon.com/512/1046/1046784.png">
<small>Produk</small>
</div>
</div>

<div class="col-3">
<div class="menu-card">
<img src="https://cdn-icons-png.flaticon.com/512/263/263142.png">
<small>Diskon</small>
</div>
</div>

<div class="col-3">
<div class="menu-card">
<img src="https://cdn-icons-png.flaticon.com/512/891/891419.png">
<small>Keranjang</small>
</div>
</div>

</div>
</div>

<!-- KATEGORI -->
<div class="container mt-4">
<div class="category">

<h5 class="mb-4">Kategori</h5>

<div class="row">

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/1041/1041884.png">
<small>Elektronik</small>
</div>

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png">
<small>Makanan</small>
</div>

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/892/892458.png">
<small>Fashion</small>
</div>

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/3076/3076129.png">
<small>Kosmetik</small>
</div>

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/1046/1046876.png">
<small>Rumah</small>
</div>

<div class="col-4 col-md-2 category-item">
<img src="https://cdn-icons-png.flaticon.com/512/869/869869.png">
<small>Lainnya</small>
</div>

</div>

</div>
</div>

<!-- PRODUK -->
<div class="container mt-5">

<h4 class="section-title mb-4">
🔥 Produk Terlaris
</h4>

<div class="row g-4">

<?php

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if($cari != ''){

$cari = mysqli_real_escape_string($conn,$cari);

$query = mysqli_query($conn,"
SELECT * FROM produk
WHERE nama_produk LIKE '%$cari%'
");

}else{

$query = mysqli_query($conn,"
SELECT * FROM produk
ORDER BY id DESC
");

}

if(mysqli_num_rows($query) > 0){

while($d = mysqli_fetch_assoc($query)){

?>

<div class="col-6 col-md-3">

<div class="card product-card position-relative">

<span class="badge-hot">
HOT
</span>

<img src="admin/gambar/<?= $d['gambar']; ?>">

<div class="card-body">

<h6>
<?= $d['nama_produk']; ?>
</h6>

<p class="price">
Rp <?= number_format($d['harga'],0,',','.'); ?>
</p>

<button class="btn-detail">
Lihat Produk
</button>

</div>

</div>

</div>

<?php
}
}else{
?>

<div class="col-12">
<div class="alert alert-warning">
Produk tidak ditemukan.
</div>
</div>

<?php } ?>

</div>
</div>

<!-- FOOTER -->
<div class="footer mt-5">
© <?= date('Y'); ?> UMKM Shop - Semua Hak Dilindungi
</div>

</body>
</html>