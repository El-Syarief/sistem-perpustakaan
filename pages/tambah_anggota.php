<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nim      = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $prodi    = mysqli_real_escape_string($conn, $_POST['prodi']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon  = mysqli_real_escape_string($conn, $_POST['telepon']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "INSERT INTO anggota
            (nim,nama,prodi,email,telepon,status)
            VALUES
            ('$nim','$nama','$prodi','$email','$telepon','$status')";

    if(mysqli_query($conn,$query)){
        echo "<script>
                alert('Data berhasil ditambahkan');
                window.location='anggota.php';
              </script>";
    }else{
        echo "<script>
                alert('Data gagal ditambahkan');
              </script>";
    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Tambah Anggota</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>NIM</label>
<input type="text" name="nim" class="form-control" required>
</div>

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="form-group">
<label>Program Studi</label>
<input type="text" name="prodi" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control">
</div>

<div class="form-group">
<label>Status</label>

<select name="status" class="form-control">

<option value="Aktif">Aktif</option>
<option value="Nonaktif">Nonaktif</option>

</select>

</div>

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fas fa-save"></i> Simpan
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