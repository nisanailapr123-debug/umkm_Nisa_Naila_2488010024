<?php
include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi Produk Masuk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


<div class="container mt-4">

<h4 class="mb-3">Transaksi Produk Masuk</h4>

<!-- FORM INPUT -->
<form action="tambah_keranjang.php" method="POST" class="row g-2 align-items-center">

    <div class="col-md-6">
        <select name="id_produk" class="form-control" required>
            <option value="">Pilih Produk</option>
            <?php while($p=mysqli_fetch_assoc($data)) { ?>
                <option value="<?= $p['id'] ?>">
                    <?= $p['nama_produk'] ?> (Stok: <?= $p['stok'] ?>)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-3">
        <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Tambah</button>
    </div>

</form>

<hr>

<!-- KERANJANG -->
<h5>Keranjang</h5>

<table class="table table-bordered">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Produk</th>
            <th width="150">Jumlah</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
<?php
if(!empty($_SESSION['keranjang'])) {
    $no = 1;
    foreach($_SESSION['keranjang'] as $id => $jumlah) {

        $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
        $p = mysqli_fetch_assoc($q);

        // kalau data tidak ditemukan, skip
        if(!$p) continue;
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['nama_produk'] ?></td>
    <td><?= $jumlah ?></td>
    <td>
        <a href="hapus_keranjang.php?id=<?= $id ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php
    }
} else {
?>
<tr>
    <td colspan="4" class="text-center">Belum ada data</td>
</tr>
<?php } ?>
</tbody>

</table>

<form action="simpan_transaksi.php" method="POST">
    <button type="submit" class="btn btn-success">
        Simpan Transaksi
    </button>
</form>

</div>

</body>
</html>