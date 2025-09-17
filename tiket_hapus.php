<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tiket WHERE id_tiket='$id'");
header("Location: tiket_tampil.php");
exit;
?>
