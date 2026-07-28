<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: peminjaman.php");
    exit;
}

$id = (int) $_GET['id'];

mysqli_begin_transaction($conn);

try {

    // Ambil semua detail buku yang dipinjam
    $detail = mysqli_query($conn, "
        SELECT id_buku, jumlah
        FROM detail_peminjaman
        WHERE id_peminjaman='$id'
    ");

    while ($row = mysqli_fetch_assoc($detail)) {

        // Kembalikan stok buku
        mysqli_query($conn, "
            UPDATE buku
            SET stok = stok + {$row['jumlah']}
            WHERE id_buku = {$row['id_buku']}
        ");
    }

    // Hapus detail peminjaman
    mysqli_query($conn, "
        DELETE FROM detail_peminjaman
        WHERE id_peminjaman='$id'
    ");

    // Hapus data peminjaman
    mysqli_query($conn, "
        DELETE FROM peminjaman
        WHERE id_peminjaman='$id'
    ");

    mysqli_commit($conn);

    echo "<script>
            alert('Data peminjaman berhasil dihapus.');
            window.location='peminjaman.php';
          </script>";

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo "<script>
            alert('Gagal menghapus data peminjaman.');
            window.location='peminjaman.php';
          </script>";
}
?>