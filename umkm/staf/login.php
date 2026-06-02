<?php
session_start();
include "koneksi.php";

// generate captcha
$chars = 'abcdefghjkmnopqrstuvwxyzABCDEFGHJKLMNOPQRSTUVWXYZ';
$captcha = substr(str_shuffle($chars), 0, 4);
$_SESSION['captcha'] = $captcha;
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Staf</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#ffffff;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    border-top:5px solid #0d6efd;
}

.btn-custom{
    background:#0d6efd;
    border:none;
    color:white;
}

.btn-custom:hover{
    background:#0b5ed7;
    color:white;
}

.captcha-box{
    font-size:24px;
    font-weight:bold;
    letter-spacing:5px;
    background:#e7f1ff;
    color:#0d6efd;
    padding:10px;
    border-radius:10px;
    text-align:center;
    border:1px solid #0d6efd;
}
</style>
</head>

<body>

<div class="card p-4" style="width:350px;">
    <h3 class="text-center mb-3">Login Staf</h3>

    <form method="POST" action="proses_login.php">
        
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <div class="captcha-box">
                <?php echo $captcha; ?>
            </div>
        </div>

        <div class="mb-3">
            <label>Masukkan CAPTCHA</label>
            <input type="text" name="captcha_input" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-custom w-100">Login</button>

    </form>
</div>

</body>
</html>