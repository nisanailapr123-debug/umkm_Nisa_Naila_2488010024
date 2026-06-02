<?php
include "koneksi.php";

$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "../admin/gambar/".$gambar);

mysqli_query($conn, "INSERT INTO produk VALUES('', '$nama','$harga','$stok','$gambar')");

header("location:index.php?menu=produk");
exit;