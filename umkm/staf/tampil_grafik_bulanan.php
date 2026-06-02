<?php
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.card-grafik{
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:#ffffff;
}
</style>

<div class="container mt-4">
    <div class="card card-grafik p-4">

        <h3 class="mb-4">📊 Grafik Pembelian Bulanan</h3>

        <canvas id="grafikPembelian"></canvas>

    </div>
</div>

<script>
const bulan = <?= json_encode($bulan) ?>;
const total = <?= json_encode($total) ?>;

// Konversi angka bulan menjadi nama bulan
const namaBulan = bulan.map(b => {
    const nama = [
        "Jan","Feb","Mar","Apr","Mei","Jun",
        "Jul","Agu","Sep","Okt","Nov","Des"
    ];
    return nama[b - 1];
});

new Chart(document.getElementById("grafikPembelian"), {
    type: "bar",
    data: {
        labels: namaBulan,
        datasets: [{
            label: "Jumlah Pembelian",
            data: total,
            backgroundColor: "#0d6efd",
            borderColor: "#0d6efd",
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<style>
#grafikPembelian{
    height:400px !important;
}
</style>