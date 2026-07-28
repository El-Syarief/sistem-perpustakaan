<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY id_kategori DESC");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">

<div class="d-flex justify-content-between">

<h1>Data Kategori Buku</h1>
<?php if ($_SESSION['role'] == "Administrator") { ?>
<a href="tambah_kategori.php" class="btn btn-primary">
Tambah Kategori
</a>
<?php } ?>
</div>

</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelKategori" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Kategori</th>
<th style="width:100px; text-align:center;">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while ($row = mysqli_fetch_assoc($data)) {
    ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama_kategori'] ?></td>


<td>

<a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>"
   class="btn btn-warning btn-sm mb-2"
   title="Edit">
    <i class="fas fa-edit"></i> Edit
</a>

<a href="#"
   class="btn btn-danger btn-sm btnHapus"
   data-id="<?= $row['id_kategori'] ?>"
   data-kategori="<?= $row['nama_kategori'] ?>"
   title="Hapus">
    <i class="fas fa-trash"></i> Hapus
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
    let kategori = $(this).data('kategori');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Kategori "' + kategori + '" akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location='hapus_kategori.php?id='+id;

        }

    });

});

</script>