<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $query = "INSERT INTO kategori_buku(nama_kategori)
              VALUES('$nama')";

    if(mysqli_query($conn,$query)){
        header("Location: kategori.php");
        exit;
    }else{
        echo "Gagal menambahkan data.";
    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Tambah Kategori</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Nama Kategori</label>
<input type="text" name="nama_kategori" class="form-control" required>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fas fa-save"></i> Simpan
</button>

<a href="kategori.php" class="btn btn-secondary">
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