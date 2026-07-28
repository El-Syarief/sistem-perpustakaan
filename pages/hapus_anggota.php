<?php

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {
    header("Location: anggota.php");
    exit;
}

include '../config/koneksi.php';

$id = (int) $_GET['id'];

if (mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota='$id'")) {

    echo "<script>
    alert('Data anggota berhasil dihapus.');
    window.location='anggota.php';
    </script>";

} else {

    echo "<script>
    alert('Data anggota gagal dihapus.');
    window.location='anggota.php';
    </script>";

}
