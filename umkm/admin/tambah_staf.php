<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    mysqli_query($conn,"INSERT INTO staf VALUES (NULL,'$nama','$username','$password','$role')");

    echo "<script>alert('Data berhasil ditambah');window.location='?menu=staf';</script>";
}
?>

<div class="card p-4">
<h4>Tambah Staf</h4>

<form method="POST" action="simpan_staf.php">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
			<option value="staf">Staf</option>
            <option value="pemilik">Pemilik</option>
        </select>
    </div>

    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="?menu=staf" class="btn btn-secondary">Kembali</a>
</form>
</div>