<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT
p.id_peminjaman,
a.nama,
b.judul,
dp.jumlah,
p.tanggal_pinjam,
p.tanggal_jatuh_tempo,
p.status
FROM peminjaman p
JOIN anggota a
ON p.id_anggota = a.id_anggota
JOIN detail_peminjaman dp
ON p.id_peminjaman = dp.id_peminjaman
JOIN buku b
ON dp.id_buku = b.id_buku
ORDER BY p.id_peminjaman DESC
");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between">

<h1>Laporan Data Peminjaman</h1>

<a href="cetak_peminjaman.php"
target="_blank"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>
Cetak PDF

</a>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelPeminjaman" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Anggota</th>
<th>Judul Buku</th>
<th>Jumlah</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['tanggal_pinjam']; ?></td>

<td><?= $row['tanggal_jatuh_tempo']; ?></td>

<td>

<?php

if($row['status']=="Dipinjam"){

echo "<span class='badge badge-warning'>Dipinjam</span>";

}else{

echo "<span class='badge badge-success'>Dikembalikan</span>";

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>