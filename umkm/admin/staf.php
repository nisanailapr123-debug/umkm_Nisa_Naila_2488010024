<?php
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
}

$data = mysqli_query($conn, "SELECT * FROM staf");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Staf</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<style>
body{
    background:#ffffff;
}

.card{
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:#ffffff;
}

/* Header tabel biru */
.table-dark{
    background:#0d6efd !important;
}

.table-dark th{
    background:#0d6efd !important;
    border-color:#0d6efd !important;
    color:white;
}

/* Tombol biru */
.btn-primary{
    background:#0d6efd;
    border-color:#0d6efd;
}

.btn-primary:hover{
    background:#0b5ed7;
    border-color:#0a58ca;
}

/* DataTables */
.dataTables_wrapper .dataTables_filter input{
    border-radius:10px;
    padding:5px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button{
    border-radius:10px !important;
}

/* Header DataTables */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter{
    background:#0d6efd;
    color:white;
    padding:10px;
    border-radius:10px;
    margin-bottom:10px;
}

/* Footer DataTables */
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate{
    background:#0d6efd;
    color:white !important;
    padding:10px;
    border-radius:10px;
    margin-top:10px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button{
    color:white !important;
}

.dataTables_wrapper .dataTables_info{
    color:white !important;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="card p-4">

<h3>👨‍💼 Data Staf</h3>

<a href="index.php" class="btn btn-secondary mb-3">⬅ Kembali</a>
<a href="?menu=tambah_staf" class="btn btn-primary mb-3">+ Tambah Staf</a>

<div class="table-responsive">
<table id="tabelStaf" class="table table-bordered table-hover text-center">
<thead class="table-dark">
<tr>
    <th>No</th>
	<th>Nama</th>
    <th>Username</th>
    <th>Password</th>
	<th>Role</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++ ?></td>
	<td><?= $row['nama'] ?></td>
    <td><?= $row['username'] ?></td>
    <td>••••••••</td>
	<td><?= $row['role'] ?></td>
    <td>
        <a href="?menu=edit_staf&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus_staf.php?id=<?= $row['id'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</tbody>

</table>
</div>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelStaf').DataTable({
        pageLength:5
    });
});
</script>

</body>
</html>