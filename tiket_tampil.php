<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
$q = mysqli_query($koneksi, "SELECT * FROM tiket ORDER BY tanggal, jam");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Tiket</title>
<style>
body {background:#1a1a1a; color:white; font-family:sans-serif;}
table {width:90%; margin:auto; border-collapse:collapse; margin-top:20px;}
table, th, td {border:1px solid #800000;}
th, td {padding:10px; text-align:center;}
a {color:#fff; background:#800000; padding:5px 10px; border-radius:5px; text-decoration:none;}
a:hover {background:#a60000;}
.add-btn {display:block; width:150px; text-align:center; margin:20px auto;}
</style>
</head>
<body>
<h2 style="text-align:center;color:#ff4d4d;">Data Tiket Bioskop</h2>
<a class="add-btn" href="tiket_tambah.php">+ Tambah Tiket</a>
<table>
<tr>
    <th>ID</th><th>Film</th><th>Tanggal</th><th>Jam</th><th>Studio</th><th>Harga</th><th>Kursi</th><th>Status</th><th>Aksi</th>
</tr>
<?php while($row = mysqli_fetch_assoc($q)){ ?>
<tr>
    <td><?php echo $row['id_tiket']; ?></td>
    <td><?php echo $row['film']; ?></td>
    <td><?php echo $row['tanggal']; ?></td>
    <td><?php echo $row['jam']; ?></td>
    <td><?php echo $row['studio']; ?></td>
    <td><?php echo $row['harga']; ?></td>
    <td><?php echo $row['kursi']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="tiket_edit.php?id=<?php echo $row['id_tiket']; ?>">Edit</a> | 
        <a href="tiket_hapus.php?id=<?php echo $row['id_tiket']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
</body>
</html>
