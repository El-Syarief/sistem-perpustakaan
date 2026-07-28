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

if ($_SESSION['role'] != "Administrator") {
    header("Location: kategori.php");
    exit;
}


include '../config/koneksi.php';

$id = (int)$_GET['id'];

// Cek apakah kategori masih digunakan
$cek = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM buku
WHERE id_kategori='$id'
");

$data = mysqli_fetch_assoc($cek);

if ($data['total'] > 0) {

    echo "<script>
    alert('Kategori tidak dapat dihapus karena masih digunakan oleh data buku.');
    window.location='kategori.php';
    </script>";
    exit;
}

// Hapus kategori
mysqli_query($conn, "
DELETE FROM kategori_buku
WHERE id_kategori='$id'
");

echo "<script>
alert('Kategori berhasil dihapus.');
window.location='kategori.php';
</script>";
