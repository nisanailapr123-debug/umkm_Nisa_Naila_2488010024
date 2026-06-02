<?php
session_start();

$id = $_POST['id_produk'];
$jumlah = $_POST['jumlah'];

if(!isset($_SESSION['keranjang'])){
    $_SESSION['keranjang'] = [];
}

if(isset($_SESSION['keranjang'][$id])){
    $_SESSION['keranjang'][$id] += $jumlah;
}else{
    $_SESSION['keranjang'][$id] = $jumlah;
}

header("location:index.php?menu=transaksimasuk");
?>