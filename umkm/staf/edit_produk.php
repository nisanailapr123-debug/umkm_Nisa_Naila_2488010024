<?php
include "koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<div class="card p-4">

<h3>Edit Produk</h3>

<form action="update_produk.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $d['id']; ?>">

<input type="hidden" name="gambar_lama" value="<?= $d['gambar']; ?>">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $d['nama_produk']; ?>">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control" value="<?= $d['harga']; ?>">
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" value="<?= $d['stok']; ?>">
</div>

<div class="mb-3">
<label>Gambar Baru</label>
<img src="../admin/gambar/<?php echo $d['gambar']; ?>" width="100"><br><br>
<input type="file" name="gambar" class="form-control">
</div>

<button class="btn btn-primary">Update</button>
<a href="produk.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

</body>
</html>