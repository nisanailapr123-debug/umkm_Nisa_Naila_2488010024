<?php
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

// FILTER
$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : "";
$selesai = isset($_GET['selesai']) ? $_GET['selesai'] : "";

$where = "";
if($mulai && $selesai){
    $where = "WHERE DATE(t.tanggal) BETWEEN '$mulai' AND '$selesai'";
}

// QUERY
$sql = "
SELECT 
    t.id_masuk,
    t.tanggal,
    p.nama_produk,
    d.jumlah
FROM produk_masuk t
JOIN produk_masuk_detail d ON t.id_masuk = d.id_masuk
JOIN produk p ON d.id_produk = p.id
$where
ORDER BY t.id_masuk DESC
";

$query = mysqli_query($conn, $sql);

if(!$query){
    die("Query Error: " . mysqli_error($conn));
}
?>


<div class="container mt-5">
<div class="card p-4">

<h3>📊 Laporan Pembelian</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali</a>

<!-- FILTER -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="mulai" class="form-control" value="<?= $mulai ?>">
    </div>
    <div class="col-md-3">
        <input type="date" name="selesai" class="form-control" value="<?= $selesai ?>">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="laporan_pembelian.php" class="btn btn-warning">Reset</a>
    </div>
</form>

<!-- TABEL -->
<div class="table-responsive">
<table id="tabelLaporan" class="table table-bordered text-center">

<thead class="table-dark">
<tr>
    <th>No</th>
    <th>ID Transaksi</th>
    <th>Tanggal</th>
    <th>Produk</th>
    <th>Jumlah</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_assoc($query)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['id_masuk'] ?></td>
    <td><?= $row['tanggal'] ?></td>
    <td><?= $row['nama_produk'] ?></td>
    <td><?= $row['jumlah'] ?></td>
</tr>
<?php 
    }
}else{
    echo "<tr><td colspan='5'>Tidak ada data</td></tr>";
}
?>

</tbody>
</table>
</div>

</div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelLaporan').DataTable({
        pageLength: 5,
        order: [[1, 'desc']]
    });
});
</script>

</body>
</html>