<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {
    echo "<script>
        alert('Akses ditolak!');
        window.location='users.php';
    </script>";
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {

        echo "<script>
        alert('Email sudah digunakan!');
        </script>";

    } else {

        mysqli_query($conn, "
            INSERT INTO users
            (nama,email,password,role)
            VALUES
            ('$nama','$email','$password','$role')
        ");

        echo "<script>
        alert('User berhasil ditambahkan');
        window.location='users.php';
        </script>";

        exit;

    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h1>Tambah User</h1>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-primary">

<h3 class="card-title">

Tambah User Baru

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="form-group">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="form-group">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="form-group">

<label>Role</label>

<select
name="role"
class="form-control"
required>

<option value="">-- Pilih Role --</option>

<option value="Administrator">

Administrator

</option>

<option value="Petugas">

Petugas

</option>

</select>

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class="fas fa-save"></i>

Simpan

</button>

<a
href="users.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>