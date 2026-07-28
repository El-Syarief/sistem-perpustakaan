<?php
session_start();

if (! isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$query = mysqli_query($conn, "
    SELECT
    buku.*,
    kategori_buku.nama_kategori
    FROM buku
    JOIN kategori_buku
    ON buku.id_kategori = kategori_buku.id_kategori
    ORDER BY buku.id_buku DESC
    ");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="d-flex justify-content-between">

<h1>Data Buku</h1>

<a href="tambah_buku.php" class="btn btn-primary">
<i class="fas fa-plus"></i> Tambah Buku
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
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
    $no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    ?>

<tr>

<td><?php echo $no++ ?></td>

<td><?php echo $row['isbn'] ?></td>

<td><?php echo $row['judul'] ?></td>

<td><?php echo $row['penulis'] ?></td>

<td><?php echo $row['penerbit'] ?></td>

<td><?php echo $row['tahun_terbit'] ?></td>

<td><?php echo $row['nama_kategori'] ?></td>

<td><?php echo $row['stok'] ?></td>

<td>

<a href="edit_buku.php?id=<?php echo $row['id_buku'] ?>" class="btn btn-warning btn-sm">
Edit
</a>
<?php if ($_SESSION['role'] == "Administrator") { ?>
<a href="#"
   class="btn btn-danger btn-sm btnHapus"
   data-id="<?php echo $row['id_buku'] ?>"
   data-judul="<?php echo $row['judul'] ?>">
Hapus
</a>
<?php } ?>
</td>

</tr>

<?php }?>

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
    let judul = $(this).data('judul');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Buku "' + judul + '" akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location = 'hapus_buku.php?id=' + id;

        }

    });

});

</script>