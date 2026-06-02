<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);
$role     = $_POST['role'];

// cek username sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Username sudah digunakan!');window.history.back();</script>";
    exit;
}

// simpan data
mysqli_query($conn, "INSERT INTO staf VALUES (NULL,'$nama','$username','$password','$role')");

echo "<script>alert('Data staf berhasil ditambahkan');window.location='?menu=staf';</script>";
?>