<?php
session_start();
include "koneksi.php";

// simpan transaksi utama
mysqli_query($conn, "INSERT INTO produk_masuk (tanggal, id_staf) VALUES (NOW(), NULL)");

// 🔥 AMBIL ID TERAKHIR (INI KUNCI)
$id_masuk = mysqli_insert_id($conn);

// loop keranjang
foreach($_SESSION['keranjang'] as $id_produk => $jumlah){

    mysqli_query($conn, "
        INSERT INTO produk_masuk_detail (id_masuk, id_produk, jumlah)
        VALUES ('$id_masuk','$id_produk','$jumlah')
    ");

    mysqli_query($conn, "
        UPDATE produk 
        SET stok = stok + $jumlah 
        WHERE id='$id_produk'
    ");
}

// kosongkan keranjang
unset($_SESSION['keranjang']);

header("location:index.php?menu=transaksimasuk");
?>