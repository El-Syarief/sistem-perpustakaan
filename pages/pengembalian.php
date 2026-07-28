<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$query = mysqli_query($conn,"
SELECT
pg.id_pengembalian,
pg.id_peminjaman,
pg.tanggal_kembali,
pg.denda,
a.nama,
p.tanggal_pinjam,
p.tanggal_jatuh_tempo
FROM pengembalian pg
JOIN peminjaman p
ON pg.id_peminjaman = p.id_peminjaman
JOIN anggota a
ON p.id_anggota = a.id_anggota
ORDER BY pg.id_pengembalian DESC
");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center">

<h1>Data Pengembalian</h1>

<a href="tambah_pengembalian.php" class="btn btn-primary">
<i class="fas fa-plus"></i>
Tambah Pengembalian
</a>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelPengembalian" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Anggota</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Tanggal Kembali</th>
<th>Denda</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= date('d-m-Y',strtotime($row['tanggal_pinjam'])); ?></td>

<td><?= date('d-m-Y',strtotime($row['tanggal_jatuh_tempo'])); ?></td>

<td><?= date('d-m-Y',strtotime($row['tanggal_kembali'])); ?></td>

<td>
Rp <?= number_format($row['denda'],0,',','.'); ?>
</td>

<td>

<a href="detail_pengembalian.php?id=<?= $row['id_pengembalian']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

Detail

</a>

<a href="#"
class="btn btn-danger btn-sm btnHapus"
data-id="<?= $row['id_pengembalian']; ?>"
data-nama="<?= $row['nama']; ?>">

<i class="fas fa-trash"></i>

Hapus

</a>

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

$('.btnHapus').click(function(e){

    e.preventDefault();

    let id = $(this).data('id');
    let nama = $(this).data('nama');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data pengembalian milik "' + nama + '" akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location='hapus_pengembalian.php?id='+id;

        }

    });

});

</script>