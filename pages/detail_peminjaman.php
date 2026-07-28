<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

// Data peminjaman
$peminjaman = mysqli_query($conn,"
SELECT
p.*,
a.nama,
a.nim,
a.prodi,
a.email
FROM peminjaman p
JOIN anggota a
ON p.id_anggota=a.id_anggota
WHERE p.id_peminjaman='$id'
");

$data = mysqli_fetch_assoc($peminjaman);

// Detail buku
$detail = mysqli_query($conn,"
SELECT
d.*,
b.judul,
b.isbn,
b.penulis,
b.penerbit
FROM detail_peminjaman d
JOIN buku b
ON d.id_buku=b.id_buku
WHERE d.id_peminjaman='$id'
");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Detail Peminjaman</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-primary text-white">
Informasi Peminjaman
</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
<th width="250">Nama Anggota</th>
<td><?= $data['nama']; ?></td>
</tr>

<tr>
<th>NIM</th>
<td><?= $data['nim']; ?></td>
</tr>

<tr>
<th>Program Studi</th>
<td><?= $data['prodi']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= $data['email']; ?></td>
</tr>

<tr>
<th>Tanggal Pinjam</th>
<td><?= $data['tanggal_pinjam']; ?></td>
</tr>

<tr>
<th>Jatuh Tempo</th>
<td><?= $data['tanggal_jatuh_tempo']; ?></td>
</tr>

<tr>
<th>Status</th>
<td>
<span class="badge badge-warning">
<?= $data['status']; ?>
</span>
</td>
</tr>

</table>

</div>

</div>

<div class="card mt-3">

<div class="card-header bg-success text-white">
Daftar Buku Dipinjam
</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>ISBN</th>
<th>Judul Buku</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Jumlah</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($detail)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['isbn']; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['penulis']; ?></td>

<td><?= $row['penerbit']; ?></td>

<td><?= $row['jumlah']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="peminjaman.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i> Kembali
</a>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>