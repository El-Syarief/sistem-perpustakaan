<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

require '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT
pg.id_pengembalian,
a.nama,
b.judul,
dp.jumlah,
pg.tanggal_kembali,
pg.denda
FROM pengembalian pg
JOIN peminjaman p
ON pg.id_peminjaman = p.id_peminjaman
JOIN anggota a
ON p.id_anggota = a.id_anggota
JOIN detail_peminjaman dp
ON p.id_peminjaman = dp.id_peminjaman
JOIN buku b
ON dp.id_buku = b.id_buku
ORDER BY pg.id_pengembalian DESC
");

$html='
<!DOCTYPE html>
<html>
<head>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:12px;
}

h2{
    text-align:center;
    margin-bottom:5px;
}

p{
    text-align:center;
    margin-top:0;
    margin-bottom:20px;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f2f2f2;
}

table th,
table td{

    border:1px solid #000;
    padding:8px;
    text-align:center;

}

.footer{

    margin-top:30px;
    text-align:right;
    font-size:11px;

}

</style>

</head>

<body>

<h2>SISTEM PERPUSTAKAAN</h2>

<p>Laporan Data Pengembalian Buku</p>

<table>

<tr>

<th>No</th>
<th>Nama Anggota</th>
<th>Judul Buku</th>
<th>Jumlah</th>
<th>Tanggal Kembali</th>
<th>Denda</th>

</tr>

';

$no=1;

while($row=mysqli_fetch_assoc($data)){

$html.='

<tr>

<td>'.$no++.'</td>

<td>'.$row['nama'].'</td>

<td>'.$row['judul'].'</td>

<td>'.$row['jumlah'].'</td>

<td>'.$row['tanggal_kembali'].'</td>

<td>Rp '.number_format($row['denda'],0,",",".").'</td>

</tr>

';

}

$html.='

</table>

<div class="footer">

Dicetak pada : '.date('d-m-Y H:i:s').'

</div>

</body>

</html>

';

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','landscape');

$dompdf->render();

$dompdf->stream("Laporan_Pengembalian.pdf",["Attachment"=>false]);

?>