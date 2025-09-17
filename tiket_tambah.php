<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

if (isset($_POST['simpan'])) {
    $film = $_POST['film'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $studio = $_POST['studio'];
    $harga = $_POST['harga'];
    $kursi = $_POST['kursi'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "INSERT INTO tiket (film,tanggal,jam,studio,harga,kursi,status)
    VALUES ('$film','$tanggal','$jam','$studio','$harga','$kursi','$status')");
    header("Location: tiket_tampil.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Tiket</title>
<style>
body {background:#1a1a1a; color:white; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh;}
form {background:#2b0000; padding:20px; border-radius:15px; box-shadow:0 0 10px #800000; width:300px;}
input, select {width:100%; padding:8px; margin:8px 0; border:none; border-radius:5px;}
button {background:#800000; color:white; padding:10px; border:none; border-radius:8px; cursor:pointer;}
button:hover {background:#a60000;}
</style>
</head>
<body>
<form method="POST">
<h2>Tambah Tiket</h2>
<input type="text" name="film" placeholder="Judul Film" required>
<input type="date" name="tanggal" required>
<input type="time" name="jam" required>
<input type="text" name="studio" placeholder="Studio" required>
<input type="number" name="harga" placeholder="Harga" required>
<input type="text" name="kursi" placeholder="Kursi" required>
<select name="status">
    <option value="available">Available</option>
    <option value="sold">Sold</option>
</select>
<button type="submit" name="simpan">Simpan</button>
</form>
</body>
</html>
