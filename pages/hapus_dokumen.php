<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM dokumen
WHERE id_dokumen='$id'
");

$row = mysqli_fetch_assoc($data);

// Hapus file dari folder
if(file_exists("../".$row['lokasi_file'])){
    unlink("../".$row['lokasi_file']);
}

// Hapus data database
mysqli_query($conn,"
DELETE FROM dokumen
WHERE id_dokumen='$id'
");

echo "<script>
alert('Dokumen berhasil dihapus.');
window.location='dokumen.php';
</script>";
?>