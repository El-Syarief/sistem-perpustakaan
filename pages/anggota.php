<?php
session_start();

if (! isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id_anggota DESC");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Data Anggota</h1>

            <a href="tambah_anggota.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Anggota
            </a>

            <a href="import_anggota.php" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Import CSV
            </a>
        </div>
    </div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelAnggota" class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Prodi</th>
<th>Email</th>
<th>Telepon</th>
<th>Status</th>
<th width="120">Aksi</th>

</tr>

</thead>

<tbody>

<?php
    $no = 1;

while ($row = mysqli_fetch_assoc($data)) {
    ?>

<tr>

<td><?php echo $no++ ?></td>

<td><?php echo $row['nim'] ?></td>

<td><?php echo $row['nama'] ?></td>

<td><?php echo $row['prodi'] ?></td>

<td><?php echo $row['email'] ?></td>

<td><?php echo $row['telepon'] ?></td>

<td>

<?php
    if ($row['status'] == "Aktif") {
        echo "<span class='badge badge-success'>Aktif</span>";
    } else {
        echo "<span class='badge badge-danger'>Nonaktif</span>";
    }
    ?>

</td>

<td>

<a href="edit_anggota.php?id=<?php echo $row['id_anggota'] ?>" class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<?php if ($_SESSION['role'] == "Administrator") { ?>
<a href="#"
   class="btn btn-danger btn-sm btnHapus"
   data-id="<?php echo $row['id_anggota'] ?>"
   data-nama="<?php echo $row['nama'] ?>">

<i class="fas fa-trash"></i>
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
    let nama = $(this).data('nama');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data anggota "' + nama + '" akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location = 'hapus_anggota.php?id=' + id;

        }

    });

});

</script>