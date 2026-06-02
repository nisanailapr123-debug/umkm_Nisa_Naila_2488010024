<?php
include "koneksi.php";

$id       = $_POST['id'];
$nama     = $_POST['nama'];      // ✅ tambahan
$username = $_POST['username'];
$role     = $_POST['role'];      // ✅ tambahan
$password = $_POST['password'];

// kalau password diisi
if(!empty($password)){
    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE staf SET 
        nama='$nama',
        username='$username',
        password='$password',
        role='$role'
        WHERE id='$id'
    ");
} else {
    mysqli_query($conn, "UPDATE staf SET 
        nama='$nama',
        username='$username',
        role='$role'
        WHERE id='$id'
    ");
}

header("location:index.php?menu=staf");
?>