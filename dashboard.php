<?php
session_start();

include 'config/config.php';
include 'config/koneksi.php';

$totalAnggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM anggota"))['total'];
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM buku"))['total'];
$totalKategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM kategori_buku"))['total'];

$totalDipinjam = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) total
FROM peminjaman
WHERE status='Dipinjam'
"))['total'];

$totalPengembalian = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) total
FROM pengembalian
"))['total'];

$totalDokumen = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) total
FROM dokumen
"))['total'];

// Buku stok menipis
$stokMenipis = mysqli_query($conn, "
SELECT judul,stok
FROM buku
WHERE stok<=3
ORDER BY stok ASC
LIMIT 5
");

// Aktivitas terbaru
$aktivitas = mysqli_query($conn, "
SELECT
a.nama,
p.status,
p.tanggal_pinjam
FROM peminjaman p
JOIN anggota a
ON p.id_anggota=a.id_anggota
ORDER BY p.id_peminjaman DESC
LIMIT 5
");

$grafik = mysqli_query($conn, "
SELECT
MONTH(tanggal_pinjam) AS bulan,
COUNT(*) AS total
FROM peminjaman
GROUP BY MONTH(tanggal_pinjam)
ORDER BY MONTH(tanggal_pinjam)
");

$bulan = [];
$total = [];

while ($g = mysqli_fetch_assoc($grafik)) {

    $namaBulan = [
        1 => "Jan",
        2 => "Feb",
        3 => "Mar",
        4 => "Apr",
        5 => "Mei",
        6 => "Jun",
        7 => "Jul",
        8 => "Ags",
        9 => "Sep",
        10 => "Okt",
        11 => "Nov",
        12 => "Des"
    ];

    $bulan[] = $namaBulan[$g['bulan']];
    $total[] = $g['total'];
}

include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
<h1>Dashboard</h1>
</div>
</section>

<section class="content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-4">
<div class="small-box bg-info">
<div class="inner">
<h3><?= $totalAnggota ?></h3>
<p>Total Anggota</p>
</div>
<div class="icon">
<i class="fas fa-users"></i>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="small-box bg-success">
<div class="inner">
<h3><?= $totalBuku ?></h3>
<p>Total Buku</p>
</div>
<div class="icon">
<i class="fas fa-book"></i>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="small-box bg-warning">
<div class="inner">
<h3><?= $totalKategori ?></h3>
<p>Total Kategori</p>
</div>
<div class="icon">
<i class="fas fa-list"></i>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="small-box bg-primary">
<div class="inner">
<h3><?= $totalDipinjam ?></h3>
<p>Sedang Dipinjam</p>
</div>
<div class="icon">
<i class="fas fa-book-reader"></i>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="small-box bg-danger">
<div class="inner">
<h3><?= $totalPengembalian ?></h3>
<p>Total Pengembalian</p>
</div>
<div class="icon">
<i class="fas fa-undo"></i>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="small-box bg-secondary">
<div class="inner">
<h3><?= $totalDokumen ?></h3>
<p>Total Dokumen</p>
</div>
<div class="icon">
<i class="fas fa-folder"></i>
</div>
</div>
</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary">

<h3 class="card-title">

<i class="fas fa-exclamation-circle"></i>

Buku Stok Menipis

</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>Judul Buku</th>
<th>Stok</th>

</tr>

</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($stokMenipis)) { ?>

<tr>

<td><?= $row['judul']; ?></td>

<td>

<span class="badge badge-danger">

<?= $row['stok']; ?>

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-header bg-success">

<h3 class="card-title">

<i class="fas fa-history"></i>

Aktivitas Terbaru

</h3>

</div>

<div class="card-body">

<table class="table table-striped">

<thead>

<tr>

<th>Nama</th>
<th>Status</th>
<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($aktivitas)) { ?>

<tr>

<td><?= $row['nama']; ?></td>

<td>

<?php
if ($row['status'] == "Dipinjam") {
    echo "<span class='badge badge-warning'>Dipinjam</span>";
} else {
    echo "<span class='badge badge-success'>Dikembalikan</span>";
}
    ?>

</td>

<td><?= $row['tanggal_pinjam']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-md-12">

<div class="card">

<div class="card-header bg-info">

<h3 class="card-title">

<i class="fas fa-chart-bar"></i>

Grafik Peminjaman Bulanan

</h3>

</div>

<div class="card-body">

<canvas id="grafikPinjam" height="90"></canvas>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPinjam');

new Chart(ctx,{

type:'bar',

data:{

labels: <?= json_encode($bulan); ?>,

datasets:[{

label:'Jumlah Peminjaman',

data: <?= json_encode($total); ?>,

backgroundColor:[
'#17a2b8',
'#28a745',
'#ffc107',
'#dc3545',
'#6f42c1',
'#fd7e14',
'#20c997',
'#007bff',
'#6610f2',
'#e83e8c',
'#198754',
'#0dcaf0'
]

}]

},

options:{

responsive:true,

plugins:{

legend:{
display:false
}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

</script>

<?php
    include 'includes/footer.php';
?>