<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM anggota ORDER BY nama ASC");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between">

<h1>Laporan Data Anggota</h1>

<a href="cetak_anggota.php"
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

<table id="tabelAnggota"
class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Prodi</th>
<th>Email</th>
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

<td><?= $row['nim']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['prodi']; ?></td>

<td><?= $row['email']; ?></td>

<td><?= $row['status']; ?></td>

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
