<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

// Data Anggota
$anggota = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama ASC");

// Data Buku
$buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC");

if (isset($_POST['simpan'])) {

    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $tanggal_pinjam = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tanggal_jatuh_tempo = mysqli_real_escape_string($conn, $_POST['tanggal_jatuh_tempo']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $jumlah = (int) $_POST['jumlah'];

    $status = "Dipinjam";

    // ==========================
    // VALIDASI
    // ==========================

    // Jumlah minimal 1
    if ($jumlah <= 0) {
        echo "<script>
                alert('Jumlah pinjaman tidak valid!');
                window.location='tambah_peminjaman.php';
              </script>";
        exit;
    }

    // Tanggal
    if ($tanggal_jatuh_tempo < $tanggal_pinjam) {
        echo "<script>
                alert('Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam!');
                window.location='tambah_peminjaman.php';
              </script>";
        exit;
    }

    // Cek stok
    $cekStok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $dataStok = mysqli_fetch_assoc($cekStok);

    if ($jumlah > $dataStok['stok']) {
        echo "<script>
                alert('Jumlah pinjaman melebihi stok buku!');
                window.location='tambah_peminjaman.php';
              </script>";
        exit;
    }

    // Cek apakah anggota masih meminjam buku yang sama
    $cekPinjam = mysqli_query($conn, "
        SELECT *
        FROM peminjaman p
        JOIN detail_peminjaman d
        ON p.id_peminjaman=d.id_peminjaman
        WHERE
        p.id_anggota='$id_anggota'
        AND d.id_buku='$id_buku'
        AND p.status='Dipinjam'
    ");

    if (mysqli_num_rows($cekPinjam) > 0) {
        echo "<script>
                alert('Anggota masih meminjam buku ini!');
                window.location='tambah_peminjaman.php';
              </script>";
        exit;
    }

    // ==========================
    // TRANSACTION
    // ==========================

    mysqli_begin_transaction($conn);

    try {

        mysqli_query($conn, "
            INSERT INTO peminjaman
            (id_anggota,tanggal_pinjam,tanggal_jatuh_tempo,status)
            VALUES
            ('$id_anggota','$tanggal_pinjam','$tanggal_jatuh_tempo','$status')
        ");

        $id_peminjaman = mysqli_insert_id($conn);

        mysqli_query($conn, "
            INSERT INTO detail_peminjaman
            (id_peminjaman,id_buku,jumlah)
            VALUES
            ('$id_peminjaman','$id_buku','$jumlah')
        ");

        mysqli_query($conn, "
            UPDATE buku
            SET stok = stok - $jumlah
            WHERE id_buku='$id_buku'
        ");

        mysqli_commit($conn);

        header("Location: peminjaman.php");
        exit;

    } catch (Exception $e) {

        mysqli_rollback($conn);

        echo "<script>
                alert('Terjadi kesalahan saat menyimpan data!');
              </script>";
    }

}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Tambah Peminjaman</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Anggota</label>

<select name="id_anggota" class="form-control" required>

<option value="">-- Pilih Anggota --</option>

<?php while ($a = mysqli_fetch_assoc($anggota)) { ?>

<option value="<?= $a['id_anggota']; ?>">
<?= $a['nama']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="form-group">
<label>Tanggal Pinjam</label>
<input type="date" name="tanggal_pinjam" class="form-control" required>
</div>

<div class="form-group">
<label>Tanggal Jatuh Tempo</label>
<input type="date" name="tanggal_jatuh_tempo" class="form-control" required>
</div>

<div class="form-group">
<label>Buku</label>

<select name="id_buku" class="form-control" required>

<option value="">-- Pilih Buku --</option>

<?php while ($b = mysqli_fetch_assoc($buku)) { ?>

<option value="<?= $b['id_buku']; ?>">
<?= $b['judul']; ?> |
ISBN: <?= $b['isbn']; ?> |
Stok: <?= $b['stok']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="form-group">
<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
min="1"
max="100"
required>

</div>

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fas fa-save"></i> Simpan
</button>

<a href="peminjaman.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</section>

</div>

<?php
include '../includes/footer.php';
?>