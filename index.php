<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($q) > 0) {
        $_SESSION['user'] = $username;
        header("Location: home.php");
        exit;
    } else {
        echo "<script>alert('Username atau password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Bioskop</title>
<style>
body {
    background-color: #1a1a1a;
    color: #fff;
    font-family: Arial, sans-serif;
    display:flex; justify-content:center; align-items:center; height:100vh;
}
.login-box {
    background:#2b0000;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 10px #800000;
    width:300px;
    text-align:center;
}
.login-box h2 {color:#ff4d4d;}
input[type=text], input[type=password] {
    width:90%; padding:10px; margin:10px 0; border:none; border-radius:8px;
}
button {
    background:#800000; color:#fff; padding:10px 20px; border:none; border-radius:8px;
    cursor:pointer; transition:0.3s;
}
button:hover { background:#a60000; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Login Bioskop</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
