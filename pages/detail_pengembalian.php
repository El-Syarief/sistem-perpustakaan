<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "
SELECT
    pg.id_pengembalian,
    pg.tanggal_kembali,
    pg.denda,

    p.id_peminjaman,
    p.tanggal_pinjam,
    p.tanggal_jatuh_tempo,
    p.status,

    a.nama,

    b.judul,
    d.jumlah

FROM pengembalian pg

JOIN peminjaman p
ON pg.id_peminjaman = p.id_peminjaman

JOIN anggota a
ON p.id_anggota = a.id_anggota

JOIN detail_peminjaman d
ON p.id_peminjaman = d.id_peminjaman

JOIN buku b
ON d.id_buku = b.id_buku

WHERE pg.id_pengembalian='$id'
");

$data = mysqli_fetch_assoc($query);

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h1>Detail Pengembalian</h1>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-info">

<h3 class="card-title">
Detail Pengembalian Buku
</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
    <th width="250">Nama Anggota</th>
    <td><?= $data['nama']; ?></td>
</tr>

<tr>
    <th>Buku</th>
    <td><?= $data['judul']; ?></td>
</tr>

<tr>
    <th>Jumlah Buku</th>
    <td><?= $data['jumlah']; ?></td>
</tr>

<tr>
    <th>Tanggal Pinjam</th>
    <td><?= date('d-m-Y', strtotime($data['tanggal_pinjam'])); ?></td>
</tr>

<tr>
    <th>Jatuh Tempo</th>
    <td><?= date('d-m-Y', strtotime($data['tanggal_jatuh_tempo'])); ?></td>
</tr>

<tr>
    <th>Tanggal Kembali</th>
    <td><?= date('d-m-Y', strtotime($data['tanggal_kembali'])); ?></td>
</tr>

<tr>
    <th>Status</th>
    <td>
        <span class="badge badge-success">
            <?= $data['status']; ?>
        </span>
    </td>
</tr>

<tr>
    <th>Denda</th>
    <td>
        Rp <?= number_format($data['denda'],0,',','.'); ?>
    </td>
</tr>

</table>

<a href="pengembalian.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Kembali
</a>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>