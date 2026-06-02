<?php
session_start();
include "koneksi.php";

// generate captcha
$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$captcha = substr(str_shuffle($chars), 0, 4);
$_SESSION['captcha'] = $captcha;
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#ff7eb3,#4facfe);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.btn-custom{
    background: linear-gradient(135deg,#ff7eb3,#4facfe);
    border:none;
    color:white;
}

.btn-custom:hover{
    opacity:0.9;
}

.captcha-box{
    font-size:24px;
    font-weight:bold;
    letter-spacing:5px;
    background:#eee;
    padding:10px;
    border-radius:10px;
    text-align:center;
}
</style>
</head>

<body>

<div class="card p-4" style="width:350px;">
    <h3 class="text-center mb-3">Login Admin</h3>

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