<?php

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

// Tambahkan ini
if ($_SESSION['role'] != "Administrator") {
    header("Location: buku.php");
    exit;
}

include '../config/koneksi.php';

$id = (int)$_GET['id'];

// Cek apakah buku pernah dipinjam
$cek = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM detail_peminjaman
    WHERE id_buku = '$id'
");

$data = mysqli_fetch_assoc($cek);

if ($data['total'] > 0) {

    echo "<script>
            alert('Buku tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
            window.location='buku.php';
          </script>";
    exit;
}

// Jika tidak memiliki riwayat peminjaman
mysqli_query($conn, "
    DELETE FROM buku
    WHERE id_buku='$id'
");

echo "<script>
        alert('Data buku berhasil dihapus.');
        window.location='buku.php';
      </script>";
exit;
