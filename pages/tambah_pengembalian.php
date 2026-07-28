<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/config.php';
include '../config/koneksi.php';

// Ambil transaksi yang masih dipinjam
$peminjaman = mysqli_query($conn, "
SELECT
p.id_peminjaman,
a.nama,
p.tanggal_pinjam,
p.tanggal_jatuh_tempo
FROM peminjaman p
JOIN anggota a
ON p.id_anggota = a.id_anggota
WHERE p.status='Dipinjam'
ORDER BY p.id_peminjaman DESC
");

if(isset($_POST['simpan'])){

    $id_peminjaman = $_POST['id_peminjaman'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    // Ambil data peminjaman
    $cek = mysqli_query($conn,"
        SELECT *
        FROM peminjaman
        WHERE id_peminjaman='$id_peminjaman'
    ");

    $pinjam = mysqli_fetch_assoc($cek);

    // Hitung keterlambatan
    $jatuhTempo = strtotime($pinjam['tanggal_jatuh_tempo']);
    $kembali = strtotime($tanggal_kembali);

    $selisih = floor(($kembali-$jatuhTempo)/86400);

    if($selisih < 0){
        $selisih = 0;
    }

    $denda = $selisih * 5000;

    mysqli_begin_transaction($conn);

    try{

        // Simpan pengembalian
        mysqli_query($conn,"
            INSERT INTO pengembalian
            (id_peminjaman,tanggal_kembali,denda)
            VALUES
            ('$id_peminjaman','$tanggal_kembali','$denda')
        ");

        // Update status peminjaman
        mysqli_query($conn,"
            UPDATE peminjaman
            SET status='Dikembalikan'
            WHERE id_peminjaman='$id_peminjaman'
        ");

        // Ambil detail buku
        $detail = mysqli_query($conn,"
            SELECT *
            FROM detail_peminjaman
            WHERE id_peminjaman='$id_peminjaman'
        ");

        while($row=mysqli_fetch_assoc($detail)){

            mysqli_query($conn,"
                UPDATE buku
                SET stok = stok + {$row['jumlah']}
                WHERE id_buku='{$row['id_buku']}'
            ");

        }

        mysqli_commit($conn);

        echo "<script>
            alert('Pengembalian berhasil disimpan.');
            window.location='pengembalian.php';
        </script>";

        exit;

    }catch(Exception $e){

        mysqli_rollback($conn);

        echo "<script>
            alert('Terjadi kesalahan.');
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

<h1>Tambah Pengembalian</h1>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header bg-primary">

<h3 class="card-title">
<i class="fas fa-undo"></i>
Form Pengembalian Buku
</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="form-group">

<label>Pilih Transaksi Peminjaman</label>

<select name="id_peminjaman"
        id="id_peminjaman"
        class="form-control"
        required>

<option value="">-- Pilih Transaksi --</option>

<?php while($row=mysqli_fetch_assoc($peminjaman)){ ?>

<option
value="<?= $row['id_peminjaman']; ?>"
data-pinjam="<?= $row['tanggal_pinjam']; ?>"
data-jatuh="<?= $row['tanggal_jatuh_tempo']; ?>">

<?= $row['nama']; ?>
|
Pinjam :
<?= $row['tanggal_pinjam']; ?>
|
Jatuh Tempo :
<?= $row['tanggal_jatuh_tempo']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Tanggal Kembali</label>

<input
type="date"
name="tanggal_kembali"
id="tanggal_kembali"
class="form-control"
value="<?= date('Y-m-d'); ?>"
required>

</div>

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Tanggal Pinjam</label>

<input
type="text"
id="tgl_pinjam"
class="form-control"
readonly>

</div>

</div>

<div class="col-md-6">

<div class="form-group">

<label>Jatuh Tempo</label>

<input
type="text"
id="tgl_jatuh"
class="form-control"
readonly>

</div>

</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Terlambat</label>

<input
type="text"
id="terlambat"
class="form-control"
readonly>

</div>

</div>

<div class="col-md-6">

<div class="form-group">

<label>Perkiraan Denda</label>

<input
type="text"
id="denda"
class="form-control"
readonly>

</div>

</div>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="fas fa-save"></i>
Simpan

</button>

<a
href="pengembalian.php"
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

<script>

const transaksi = document.getElementById('id_peminjaman');
const tanggalKembali = document.getElementById('tanggal_kembali');

function hitungDenda(){

    let option = transaksi.options[transaksi.selectedIndex];

    if(option.value==""){

        document.getElementById('tgl_pinjam').value="";
        document.getElementById('tgl_jatuh').value="";
        document.getElementById('terlambat').value="";
        document.getElementById('denda').value="";

        return;
    }

    let pinjam = option.getAttribute('data-pinjam');
    let jatuh = option.getAttribute('data-jatuh');

    document.getElementById('tgl_pinjam').value = pinjam;
    document.getElementById('tgl_jatuh').value = jatuh;

    let tglKembali = new Date(tanggalKembali.value);
    let tglJatuh = new Date(jatuh);

    let selisih = Math.floor((tglKembali - tglJatuh) / (1000*60*60*24));

    if(selisih < 0){
        selisih = 0;
    }

    let denda = selisih * 5000;

    document.getElementById('terlambat').value = selisih + " Hari";

    document.getElementById('denda').value =
        "Rp " + denda.toLocaleString('id-ID');

}

transaksi.addEventListener('change', hitungDenda);

tanggalKembali.addEventListener('change', hitungDenda);

</script>