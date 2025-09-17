<?php
$host = "localhost";
$user = "xiirpl3-30"; // ganti jika bukan root
$pass = "0088822901";
$db   = "db_xiirpl3-30_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
