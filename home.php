<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body {background:#1a1a1a; color:white; font-family:sans-serif; text-align:center;}
a {
    color:#fff; background:#800000; padding:10px 20px; border-radius:8px; margin:10px;
    text-decoration:none; display:inline-block; transition:0.3s;
}
a:hover { background:#a60000; }
</style>
</head>
<body>
<h1>Selamat Datang, <?php echo $_SESSION['user']; ?>!</h1>
<a href="tiket_tampil.php">Kelola Tiket</a>
<a href="logout.php">Logout</a>
</body>
</html>
