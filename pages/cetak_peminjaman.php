<?php
session_start();

require '../vendor/autoload.php';

use Dompdf\Dompdf;

include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT
p.id_peminjaman,
a.nama,
b.judul,
dp.jumlah,
p.tanggal_pinjam,
p.tanggal_jatuh_tempo,
p.status
FROM peminjaman p
JOIN anggota a
ON p.id_anggota = a.id_anggota
JOIN detail_peminjaman dp
ON p.id_peminjaman = dp.id_peminjaman
JOIN buku b
ON dp.id_buku = b.id_buku
ORDER BY p.id_peminjaman DESC
");

$html .= '

<tr bgcolor="#eeeeee">

<th>No</th>
<th>Nama Anggota</th>
<th>Judul Buku</th>
<th>Jumlah</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Status</th>

</tr>

';

$no=1;

while($row=mysqli_fetch_assoc($data)){

$html .= '

<tr>

<td>'.$no++.'</td>

<td>'.$row['nama'].'</td>

<td>'.$row['judul'].'</td>

<td>'.$row['jumlah'].'</td>

<td>'.$row['tanggal_pinjam'].'</td>

<td>'.$row['tanggal_jatuh_tempo'].'</td>

<td>'.$row['status'].'</td>

</tr>

';

}

$html.='</table>';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','landscape');

$dompdf->render();

$dompdf->stream("laporan_peminjaman.pdf",array("Attachment"=>false));