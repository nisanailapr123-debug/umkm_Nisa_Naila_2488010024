<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM staf WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    if($_POST['password'] != ""){
        $password = md5($_POST['password']);
        mysqli_query($conn,"UPDATE staf SET nama='$nama', username='$username', password='$password', role='$role' WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE staf SET nama='$nama', username='$username', role='$role' WHERE id='$id'");
    }

    echo "<script>alert('Data berhasil diupdate');window.location='?menu=staf';</script>";
}
?>

<div class="card p-4">
<h4>Edit Staf</h4>

<form method="POST">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $d['nama'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" value="<?= $d['username'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="pemilik" <?= $d['role']=='pemilik'?'selected':'' ?>>Pemilik/CEO</option>
			<option value="staf" <?= $d['role']=='staf'?'selected':'' ?>>Staf</option>
        </select>
    </div>

    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="?menu=staf" class="btn btn-secondary">Kembali</a>
</form>
</div>