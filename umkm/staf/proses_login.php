<?php
session_start();
include "koneksi.php";

// ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
$captcha_input = $_POST['captcha_input'];

// cek captcha
if($captcha_input != $_SESSION['captcha']){
    echo "<script>alert('Captcha salah!');window.location='login.php';</script>";
    exit;
}

// cek user ke database
$data = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username'");
$user = mysqli_fetch_assoc($data);

// cek apakah user ditemukan
if($user){
    
    // 🔐 jika masih pakai md5
    if(md5($password) == $user['password']){
        
        // set session
        $_SESSION['admin'] = $user['username'];
		$_SESSION['nama'] = $user['nama'];
        $_SESSION['role']  = $user['role'];

        echo "<script>alert('Login berhasil');window.location='index.php';</script>";
    
    }else{
        echo "<script>alert('Password salah!');window.location='login.php';</script>";
    }

}else{
    echo "<script>alert('Username tidak ditemukan!');window.location='login.php';</script>";
}
?>