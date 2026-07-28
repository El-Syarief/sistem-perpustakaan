<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];

// Cari data pengembalian
$data = mysqli_query($conn, "
SELECT id_peminjaman
FROM pengembalian
WHERE id_pengembalian='$id'
");

if(mysqli_num_rows($data) == 0){

    echo "<script>
        alert('Data tidak ditemukan!');
        window.location='pengembalian.php';
    </script>";

    exit;
}

$row = mysqli_fetch_assoc($data);

mysqli_begin_transaction($conn);

try{

    // Hapus data pengembalian
    mysqli_query($conn,"
        DELETE FROM pengembalian
        WHERE id_pengembalian='$id'
    ");

    // Kembalikan status menjadi Dipinjam
    mysqli_query($conn,"
        UPDATE peminjaman
        SET status='Dipinjam'
        WHERE id_peminjaman='{$row['id_peminjaman']}'
    ");

    mysqli_commit($conn);

    echo "<script>
        alert('Data pengembalian berhasil dihapus.');
        window.location='pengembalian.php';
    </script>";

}catch(Exception $e){

    mysqli_rollback($conn);

    echo "<script>
        alert('Gagal menghapus data.');
        window.location='pengembalian.php';
    </script>";

}
?>