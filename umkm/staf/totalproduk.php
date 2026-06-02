<?php
include"koneksi.php";
$query = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
$data = mysqli_fetch_assoc($query);

echo $data['total'];
?>