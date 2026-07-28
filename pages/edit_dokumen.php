<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM dokumen WHERE id_dokumen='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $versi = mysqli_real_escape_string($conn,$_POST['versi']);

    // Cek apakah upload file baru
    if($_FILES['file']['name'] != ""){

        $namaFile = $_FILES['file']['name'];
        $tmpFile = $_FILES['file']['tmp_name'];
        $ukuran = $_FILES['file']['size'];

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $allowed = ['pdf','doc','docx','xls','xlsx'];

        if(!in_array($ext,$allowed)){

            echo "<script>alert('Format file tidak didukung');</script>";

        }elseif($ukuran > 5*1024*1024){

            echo "<script>alert('Ukuran file maksimal 5 MB');</script>";

        }else{

            // Hapus file lama
            if(file_exists("../".$row['lokasi_file'])){
                unlink("../".$row['lokasi_file']);
            }

            $namaBaru = time()."_".$namaFile;
            $folder = "../uploads/dokumen/".$namaBaru;

            move_uploaded_file($tmpFile,$folder);

            mysqli_query($conn,"
                UPDATE dokumen SET
                judul='$judul',
                nama_file='$namaBaru',
                jenis_file='$ext',
                lokasi_file='uploads/dokumen/$namaBaru',
                versi='$versi'
                WHERE id_dokumen='$id'
            ");

        }

    }else{

        mysqli_query($conn,"
            UPDATE dokumen SET
            judul='$judul',
            versi='$versi'
            WHERE id_dokumen='$id'
        ");

    }

    echo "<script>
        alert('Dokumen berhasil diperbarui.');
        window.location='dokumen.php';
    </script>";

    exit;

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Edit Dokumen</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-warning">
<h3 class="card-title">Edit Dokumen</h3>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Judul</label>
<input type="text" name="judul" class="form-control"
value="<?= $row['judul']; ?>" required>
</div>

<div class="form-group">
<label>File Lama</label><br>
<a href="../<?= $row['lokasi_file']; ?>" target="_blank">
<?= $row['nama_file']; ?>
</a>
</div>

<div class="form-group">
<label>Upload File Baru (Opsional)</label>
<input type="file" name="file" class="form-control">
<small class="text-muted">
Kosongkan jika tidak ingin mengganti file.
</small>
</div>

<div class="form-group">
<label>Versi</label>
<input type="text" name="versi"
class="form-control"
value="<?= $row['versi']; ?>">
</div>

<button class="btn btn-success" name="update">
<i class="fas fa-save"></i>
Update
</button>

<a href="dokumen.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>