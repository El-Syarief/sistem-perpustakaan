<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$kategori = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $id_kategori = mysqli_real_escape_string($conn,$_POST['id_kategori']);
    $isbn = mysqli_real_escape_string($conn,$_POST['isbn']);
    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $penulis = mysqli_real_escape_string($conn,$_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn,$_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn,$_POST['tahun_terbit']);
    $stok = mysqli_real_escape_string($conn,$_POST['stok']);

    $query = "UPDATE buku SET
                id_kategori='$id_kategori',
                isbn='$isbn',
                judul='$judul',
                penulis='$penulis',
                penerbit='$penerbit',
                tahun_terbit='$tahun',
                stok='$stok'
              WHERE id_buku='$id'";

    if(mysqli_query($conn,$query)){
        echo "<script>
                alert('Buku berhasil diupdate');
                window.location='buku.php';
              </script>";
    }else{
        echo "<script>
                alert('Buku gagal diupdate');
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
<h1>Edit Buku</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Kategori Buku</label>

<select name="id_kategori" class="form-control" required>

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option value="<?= $k['id_kategori']; ?>"
<?= ($row['id_kategori']==$k['id_kategori']) ? 'selected' : '' ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">
<label>ISBN</label>
<input type="text" name="isbn" class="form-control" value="<?= $row['isbn'] ?>" required>
</div>

<div class="form-group">
<label>Judul Buku</label>
<input type="text" name="judul" class="form-control" value="<?= $row['judul'] ?>" required>
</div>

<div class="form-group">
<label>Penulis</label>
<input type="text" name="penulis" class="form-control" value="<?= $row['penulis'] ?>" required>
</div>

<div class="form-group">
<label>Penerbit</label>
<input type="text" name="penerbit" class="form-control" value="<?= $row['penerbit'] ?>" required>
</div>

<div class="form-group">
<label>Tahun Terbit</label>
<input type="number" name="tahun_terbit" class="form-control" value="<?= $row['tahun_terbit'] ?>" required>
</div>

<div class="form-group">
<label>Stok</label>
<input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required>
</div>

<button type="submit" name="update" class="btn btn-success">
<i class="fas fa-save"></i> Update
</button>

<a href="buku.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>