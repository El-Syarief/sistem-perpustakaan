<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$query = mysqli_query($conn, "
SELECT
p.*,
a.nama
FROM peminjaman p
JOIN anggota a
ON p.id_anggota=a.id_anggota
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

<h1>Data Peminjaman</h1>

<a href="tambah_peminjaman.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Tambah Peminjaman

</a>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelPeminjaman"
class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Anggota</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['tanggal_pinjam'] ?></td>

<td><?= $row['tanggal_jatuh_tempo'] ?></td>

<td><?= $row['status'] ?></td>

<td>

<a href="detail_peminjaman.php?id=<?= $row['id_peminjaman'] ?>"
class="btn btn-info btn-sm">

Detail

</a>

<a href="#"
class="btn btn-danger btn-sm btnHapus"
data-id="<?= $row['id_peminjaman'] ?>"
data-nama="<?= $row['nama'] ?>">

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

<?php
    include '../includes/footer.php';
?>
<script>

$('.btnHapus').click(function(e){

    e.preventDefault();

    let id = $(this).data('id');
    let nama = $(this).data('nama');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data peminjaman milik "' + nama + '" akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location = 'hapus_peminjaman.php?id=' + id;

        }

    });

});

</script>