<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {

    echo "<script>

    alert('Akses ditolak!');

    window.location='../pages/kategori.php';

    </script>";

    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM kategori_buku WHERE id_kategori='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);


    $query = "UPDATE kategori_buku
              SET
              nama_kategori='$nama'
              WHERE id_kategori='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: kategori.php");
        exit;
    } else {
        echo "Gagal mengubah data.";
    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Edit Kategori</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
value="<?= $row['nama_kategori']; ?>"
required>

</div>

<div class="form-group">
<label>Deskripsi</label>



</div>

<button class="btn btn-success" name="update">
<i class="fas fa-save"></i> Update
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