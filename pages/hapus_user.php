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

include '../config/koneksi.php';

$id = $_GET['id'];

// Jangan izinkan admin menghapus dirinya sendiri
if($id == $_SESSION['id_user']){

    echo "<script>

    alert('Administrator yang sedang login tidak boleh dihapus!');

    window.location='users.php';

    </script>";

    exit;

}

mysqli_query($conn,"DELETE FROM users WHERE id_user='$id'");

echo "<script>

alert('User berhasil dihapus');

window.location='users.php';

</script>";