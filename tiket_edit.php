<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM tiket WHERE id_tiket='$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $film = $_POST['film'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $studio = $_POST['studio'];
    $harga = $_POST['harga'];
    $kursi = $_POST['kursi'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "UPDATE tiket SET film='$film', tanggal='$tanggal', jam='$jam', studio='$studio',
    harga='$harga', kursi='$kursi', status='$status' WHERE id_tiket='$id'");
    header("Location: tiket_tampil.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Tiket</title>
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
<h2>Edit Tiket</h2>
<input type="text" name="film" value="<?php echo $data['film']; ?>" required>
<input type="date" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>
<input type="time" name="jam" value="<?php echo $data['jam']; ?>" required>
<input type="text" name="studio" value="<?php echo $data['studio']; ?>" required>
<input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
<input type="text" name="kursi" value="<?php echo $data['kursi']; ?>" required>
<select name="status">
    <option value="available" <?php if($data['status']=="available") echo "selected"; ?>>Available</option>
    <option value="sold" <?php if($data['status']=="sold") echo "selected"; ?>>Sold</option>
</select>
<button type="submit" name="update">Update</button>
</form>
</body>
</html>
