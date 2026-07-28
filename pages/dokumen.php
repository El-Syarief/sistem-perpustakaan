<?php
session_start();


if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$query = mysqli_query($conn, "
SELECT *
FROM dokumen
ORDER BY id_dokumen DESC
");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center">

<h1>Data Dokumen</h1>

<a href="tambah_dokumen.php" class="btn btn-primary">
<i class="fas fa-plus"></i> Tambah Dokumen
</a>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelDokumen" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Judul</th>
<th>Nama File</th>
<th>Jenis</th>
<th>Versi</th>
<th>Tanggal Upload</th>
<th width="230">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['nama_file']; ?></td>

<td><?= strtoupper($row['jenis_file']); ?></td>

<td><?= $row['versi']; ?></td>

<td><?= date('d-m-Y', strtotime($row['tanggal_upload'])); ?></td>

<td>

<a href="../<?= $row['lokasi_file']; ?>"
class="btn btn-success btn-sm mb-1"
download>

<i class="fas fa-download"></i>

Download

</a>
<?php if ($_SESSION['role'] == "Administrator") { ?>
<a href="edit_dokumen.php?id=<?= $row['id_dokumen']; ?>"
class="btn btn-warning btn-sm mb-1">

<i class="fas fa-edit"></i>

Edit

</a>

<a href="hapus_dokumen.php?id=<?= $row['id_dokumen']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus dokumen ini?')">

<i class="fas fa-trash"></i>

Hapus

</a>
<?php } ?>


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

<script>
</script>