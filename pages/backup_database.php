<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "Administrator") {

    echo "<script>

    alert('Akses ditolak!');

    window.location='../dashboard.php';

    </script>";

    exit;
}

include '../config/koneksi.php';

$database = "db_perpustakaan";

$tables = array();

$result = mysqli_query($conn, "SHOW TABLES");

while($row = mysqli_fetch_row($result)){
    $tables[] = $row[0];
}

$sqlScript = "";

foreach($tables as $table){

    $result = mysqli_query($conn, "SHOW CREATE TABLE $table");
    $row = mysqli_fetch_row($result);

    $sqlScript .= "\n\n".$row[1].";\n\n";

    $result = mysqli_query($conn, "SELECT * FROM $table");

    while($row = mysqli_fetch_assoc($result)){

        $sqlScript .= "INSERT INTO `$table` (";

        $sqlScript .= implode("`, `", array_keys($row));

        $sqlScript .= "`) VALUES ('";

        $sqlScript .= implode("','", array_map(function($value){

            return addslashes($value);

        }, array_values($row)));

        $sqlScript .= "');\n";

    }

    $sqlScript .= "\n\n";

}

$backup_file = $database."_".date("Y-m-d_H-i-s").".sql";

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=".$backup_file);

echo $sqlScript;

exit;