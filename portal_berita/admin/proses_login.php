<?php
session_start();
include "koneksi.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']);
$captcha_input = $_POST['captcha'];

// cek captcha
if ($captcha_input != $_SESSION['captcha']) {
    header("Location: login.php?error=Captcha salah!");
    exit;
}

// cek user
$query = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: index.php");
    exit;
} else {
    header("Location: login.php?error=Username atau password salah!");
    exit;
}
?>