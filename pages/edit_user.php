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

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id'");
$user = mysqli_fetch_assoc($data);

if (!$user) {
    echo "<script>
        alert('Data tidak ditemukan!');
        window.location='users.php';
    </script>";
    exit;
}

if (isset($_POST['update'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);
    $password = $_POST['password'];

    // Cek email dipakai user lain
    $cek = mysqli_query($conn, "
        SELECT *
        FROM users
        WHERE email='$email'
        AND id_user!='$id'
    ");

    if (mysqli_num_rows($cek) > 0) {

        echo "<script>
            alert('Email sudah digunakan!');
        </script>";

    } else {

        if (!empty($password)) {

            $password = $_POST['password'];

            mysqli_query($conn, "
                UPDATE users
                SET
                    nama='$nama',
                    email='$email',
                    password='$password',
                    role='$role'
                WHERE id_user='$id'
            ");

        } else {

            mysqli_query($conn, "
                UPDATE users
                SET
                    nama='$nama',
                    email='$email',
                    role='$role'
                WHERE id_user='$id'
            ");

        }

        echo "<script>
            alert('User berhasil diupdate');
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

<h1>Edit User</h1>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-warning">

<h3 class="card-title">

Edit User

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
value="<?= $user['nama']; ?>"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= $user['email']; ?>"
required>

</div>

<div class="form-group">

<label>Password Baru</label>

<input
type="password"
name="password"
class="form-control">

<small class="text-muted">
Kosongkan jika password tidak ingin diganti.
</small>

</div>

<div class="form-group">

<label>Role</label>

<select
name="role"
class="form-control"
required>

<option value="Administrator"
<?= ($user['role'] == "Administrator") ? 'selected' : ''; ?>>

Administrator

</option>

<option value="Petugas"
<?= ($user['role'] == "Petugas") ? 'selected' : ''; ?>>

Petugas

</option>

</select>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="fas fa-save"></i>

Update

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