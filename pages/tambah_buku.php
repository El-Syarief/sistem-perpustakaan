<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

// Ambil data kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");

if(isset($_POST['simpan'])){

    $id_kategori = mysqli_real_escape_string($conn,$_POST['id_kategori']);
    $isbn = mysqli_real_escape_string($conn,$_POST['isbn']);
    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $penulis = mysqli_real_escape_string($conn,$_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn,$_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn,$_POST['tahun_terbit']);
    $stok = mysqli_real_escape_string($conn,$_POST['stok']);

    $query = "INSERT INTO buku
    (id_kategori,isbn,judul,penulis,penerbit,tahun_terbit,stok)
    VALUES
    ('$id_kategori','$isbn','$judul','$penulis','$penerbit','$tahun','$stok')";

    if(mysqli_query($conn,$query)){
        echo "<script>
                alert('Buku berhasil ditambahkan');
                window.location='buku.php';
              </script>";
    }else{
        echo "<script>
                alert('Buku gagal ditambahkan');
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
<h1>Tambah Buku</h1>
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

<option value="">-- Pilih Kategori --</option>

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option value="<?= $k['id_kategori']; ?>">
<?= $k['nama_kategori']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="form-group">
<label>ISBN</label>
<input type="text" name="isbn" class="form-control" required>
</div>

<div class="form-group">
<label>Judul Buku</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="form-group">
<label>Penulis</label>
<input type="text" name="penulis" class="form-control" required>
</div>

<div class="form-group">
<label>Penerbit</label>
<input type="text" name="penerbit" class="form-control" required>
</div>

<div class="form-group">
<label>Tahun Terbit</label>
<input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100" required>
</div>

<div class="form-group">
<label>Stok</label>
<input type="number" name="stok" class="form-control" min="0" required>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fas fa-save"></i> Simpan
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

<?php
include '../includes/footer.php';
?>