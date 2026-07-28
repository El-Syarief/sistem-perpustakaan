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

$data = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama ASC");

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

body{
    font-family: Arial, sans-serif;
    font-size:12px;
}

h2{
    text-align:center;
    margin-bottom:5px;
}

p{
    text-align:center;
    margin-top:0;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
}

table th{
    background:#f2f2f2;
}

.footer{
    margin-top:30px;
    text-align:right;
}

</style>
</head>

<body>

<h2>LAPORAN DATA ANGGOTA</h2>

<p>Sistem Informasi Perpustakaan</p>

<table>

<tr>
<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Prodi</th>
<th>Email</th>
<th>Status</th>
</tr>
';

$no = 1;

while($row=mysqli_fetch_assoc($data)){

$html .= '

<tr>

<td>'.$no++.'</td>

<td>'.$row['nim'].'</td>

<td>'.$row['nama'].'</td>

<td>'.$row['prodi'].'</td>

<td>'.$row['email'].'</td>

<td>'.$row['status'].'</td>

</tr>

';

}

$html .= '

</table>

<div class="footer">

Dicetak pada :
'.date('d-m-Y H:i').'

</div>

</body>

</html>

';

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Laporan_Anggota.pdf",[
    "Attachment"=>false
]);

?>