<?php
session_start();

if($_SESSION['role'] != "Administrator"){

    echo "<script>

    alert('Akses ditolak!');

    window.location='anggota.php';

    </script>";

    exit;

}

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

$berhasil = 0;
$duplikat = 0;

if(isset($_POST['import'])){

    if($_FILES['file']['name'] != ""){

        $namaFile = $_FILES['file']['tmp_name'];

        $file = fopen($namaFile, "r");

        // Lewati header CSV
        fgetcsv($file);

        while(($data = fgetcsv($file,1000,",")) !== FALSE){

            $nim      = mysqli_real_escape_string($conn,$data[0]);
            $nama     = mysqli_real_escape_string($conn,$data[1]);
            $prodi    = mysqli_real_escape_string($conn,$data[2]);
            $email    = mysqli_real_escape_string($conn,$data[3]);
            $telepon  = mysqli_real_escape_string($conn,$data[4]);
            $status   = mysqli_real_escape_string($conn,$data[5]);

            // Cek NIM sudah ada atau belum
            $cek = mysqli_query($conn,"
                SELECT *
                FROM anggota
                WHERE nim='$nim'
            ");

            if(mysqli_num_rows($cek)>0){

                $duplikat++;

            }else{

                mysqli_query($conn,"
                    INSERT INTO anggota
                    (nim,nama,prodi,email,telepon,status)
                    VALUES
                    ('$nim','$nama','$prodi','$email','$telepon','$status')
                ");

                $berhasil++;

            }

        }

        fclose($file);

    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h1>Import Data Anggota</h1>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-success">

<h3 class="card-title">

<i class="fas fa-file-csv"></i>

Import CSV Anggota

</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Pilih File CSV</label>

<input
type="file"
name="file"
class="form-control"
accept=".csv"
required>

</div>

<button
type="submit"
name="import"
class="btn btn-success">

<i class="fas fa-upload"></i>

Import Data

</button>

<a
href="../template/template_anggota.csv"
class="btn btn-info">

<i class="fas fa-download"></i>

Download Template

</a>

<a
href="anggota.php"
class="btn btn-secondary">

Kembali

</a>

</form>

<?php if(isset($_POST['import'])){ ?>

<hr>

<div class="alert alert-success">

<b>Import selesai.</b>

<br><br>

Berhasil ditambahkan :
<b><?= $berhasil; ?></b>

<br>

Data duplikat :
<b><?= $duplikat; ?></b>

</div>

<?php } ?>

</div>

</div>

</div>

</section>

</div>

<?php include '../includes/footer.php'; ?>