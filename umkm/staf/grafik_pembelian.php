<?php
include "koneksi.php";

$data = mysqli_query($conn, "
SELECT 
    MONTH(t.tanggal) as bulan,
    SUM(d.jumlah) as total
FROM produk_masuk t
JOIN produk_masuk_detail d ON t.id_masuk = d.id_masuk
GROUP BY MONTH(t.tanggal)
ORDER BY bulan
");

$bulan = [];
$total = [];

while($row = mysqli_fetch_assoc($data)){
    $bulan[] = $row['bulan'];
    $total[] = $row['total'];
}
?>