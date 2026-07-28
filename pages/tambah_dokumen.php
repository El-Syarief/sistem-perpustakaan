<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {

    echo "<script>

    alert('Akses ditolak!');

    window.location='../pages/dokumen.php';

    </script>";

    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $versi = mysqli_real_escape_string($conn, $_POST['versi']);

    $namaFile = $_FILES['file']['name'];
    $tmpFile = $_FILES['file']['tmp_name'];
    $ukuran = $_FILES['file']['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['pdf','doc','docx','xls','xlsx'];

    if (!in_array($ext, $allowed)) {

        echo "<script>
        alert('Format file tidak didukung!');
        </script>";

    } elseif ($ukuran > 5 * 1024 * 1024) {

        echo "<script>
        alert('Ukuran file maksimal 5 MB');
        </script>";

    } else {

        $namaBaru = time()."_".$namaFile;

        $folder = "../uploads/dokumen/".$namaBaru;

        if (move_uploaded_file($tmpFile, $folder)) {

            mysqli_query($conn, "
            INSERT INTO dokumen
            (
                judul,
                nama_file,
                jenis_file,
                lokasi_file,
                versi,
                tanggal_upload
            )
            VALUES
            (
                '$judul',
                '$namaBaru',
                '$ext',
                'uploads/dokumen/$namaBaru',
                '$versi',
                CURDATE()
            )
            ");

            echo "<script>

            alert('Dokumen berhasil diupload.');

            window.location='dokumen.php';

            </script>";

            exit;

        } else {

            echo "<script>
            alert('Upload gagal.');
            </script>";

        }

    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h1>Tambah Dokumen</h1>

</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-primary">

<h3 class="card-title">

Upload Dokumen

</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Judul Dokumen</label>

<input
type="text"
name="judul"
class="form-control"
required>

</div>

<div class="form-group">

<label>File</label>

<input
type="file"
name="file"
class="form-control"
required>

<small class="text-muted">
Format: PDF, DOC, DOCX, XLS, XLSX (Maks. 5 MB)
</small>

</div>

<div class="form-group">

<label>Versi</label>

<input
type="text"
name="versi"
class="form-control"
placeholder="Contoh: 1.0"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="fas fa-save"></i>

Simpan

</button>

<a
href="dokumen.php"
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