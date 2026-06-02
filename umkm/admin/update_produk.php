<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$gambar_lama = $_POST['gambar_lama'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

if($gambar != ""){
    move_uploaded_file($tmp, "gambar/".$gambar);
} else {
    $gambar = $gambar_lama;
}

mysqli_query($conn, "UPDATE produk SET 
nama_produk='$nama',
harga='$harga',
stok='$stok',
gambar='$gambar'
WHERE id='$id'");

header("location:index.php?menu=produk");
?>