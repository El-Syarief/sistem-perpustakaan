<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {

    echo "<script>

    alert('Akses ditolak!');

    window.location='../dashboard.php';

    </script>";

    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user ASC");

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid d-flex justify-content-between">

<h1>Kelola User</h1>

<a href="tambah_user.php" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah User
</a>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table id="tabelUser" class="table table-bordered table-striped">

<thead>

<tr>

<th width="60">No</th>
<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['email']; ?></td>

<td>

<?php
if($row['role']=="Administrator"){
    echo '<span class="badge badge-danger">Administrator</span>';
}else{
    echo '<span class="badge badge-success">Petugas</span>';
}
?>

</td>

<td>

<a href="edit_user.php?id=<?= $row['id_user']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a href="hapus_user.php?id=<?= $row['id_user']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user ini?')">

<i class="fas fa-trash"></i>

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