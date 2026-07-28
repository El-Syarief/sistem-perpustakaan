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
b.*,
k.nama_kategori
FROM buku b
JOIN kategori_buku k
ON b.id_kategori=k.id_kategori
ORDER BY b.judul ASC
");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between">

<h1>Laporan Data Buku</h1>

<a href="cetak_buku.php"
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

<table id="tabelBuku" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>ISBN</th>
<th>Judul</th>
<th>Kategori</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['isbn']; ?></td>
<td><?= $row['judul']; ?></td>
<td><?= $row['nama_kategori']; ?></td>
<td><?= $row['penulis']; ?></td>
<td><?= $row['penerbit']; ?></td>
<td><?= $row['tahun_terbit']; ?></td>
<td><?= $row['stok']; ?></td>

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