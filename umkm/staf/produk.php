<?php
include "koneksi.php";


$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables -->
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

img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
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

/* Tombol */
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

.dataTables_wrapper .dataTables_info{
    color:white !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button{
    color:white !important;
}

/* Hover tabel */
.table-hover tbody tr:hover{
    background:#f0f7ff;
}
</style>
</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h3 class="mb-3">📦 Data Produk</h3>

        <!-- Tombol -->
        <button onclick=history.back() class="btn btn-secondary mb-3">Kembali</button>
        <a href="?menu=tambah_produk" class="btn btn-primary mb-3">+ Tambah Produk</a>

        <!-- Tabel -->
        <div class="table-responsive">
        <table id="tabelProduk" class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td>Rp <?= number_format($row['harga']) ?></td>
                    <td>
                        <?php if($row['stok'] > 0){ ?>
                            <span class="badge bg-success"><?= $row['stok'] ?></span>
                        <?php } else { ?>
                            <span class="badge bg-danger">Habis</span>
                        <?php } ?>
                    </td>
                    <td>
                        <img src="../admin/gambar/<?= $row['gambar'] ?>">
                    </td>
                    <td>
                        <a href="?menu=edit_produk&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus_produk.php?id=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus produk ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>
        </div>

    </div>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Aktifkan DataTables -->
<script>
$(document).ready(function() {
    $('#tabelProduk').DataTable({
        "pageLength": 5,
        "lengthMenu": [5, 10, 25, 50],
        "ordering": true,
        "searching": true,
        "language": {
            "search": "🔍 Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": {
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>

</body>
</html>