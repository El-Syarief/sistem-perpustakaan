<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "UPDATE anggota SET
                nim='$nim',
                nama='$nama',
                prodi='$prodi',
                email='$email',
                telepon='$telepon',
                status='$status'
              WHERE id_anggota='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data berhasil diubah');
                window.location='anggota.php';
              </script>";
    } else {
        echo "<script>alert('Data gagal diubah');</script>";
    }

}
?>

<?php
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Edit Anggota</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>NIM</label>
<input type="text" name="nim" class="form-control" value="<?= $row['nim'] ?>" required>
</div>

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
</div>

<div class="form-group">
<label>Program Studi</label>
<input type="text" name="prodi" class="form-control" value="<?= $row['prodi'] ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
</div>

<div class="form-group">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control" value="<?= $row['telepon'] ?>">
</div>

<div class="form-group">
<label>Status</label>

<select name="status" class="form-control">

<option value="Aktif" <?= ($row['status'] == "Aktif") ? "selected" : "" ?>>Aktif</option>

<option value="Nonaktif" <?= ($row['status'] == "Nonaktif") ? "selected" : "" ?>>Nonaktif</option>

</select>

</div>

<button class="btn btn-success" name="update">
<i class="fas fa-save"></i> Update
</button>

<a href="anggota.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</section>

</div>

<?php
include '../includes/footer.php';
?>