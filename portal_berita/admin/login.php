
<?php
session_start();
include "koneksi.php"; // koneksi database

// generate captcha baru setiap halaman login dibuka
$captcha = substr(str_shuffle("ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789"), 0, 4);
$_SESSION['captcha'] = $captcha;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #000080;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card {
    border-radius: 20px;
    padding: 20px;
    
}
.captcha-box {
    font-weight: bold;
    font-size: 24px;
    letter-spacing: 5px;
    background: #021c32;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
}
.card {
    border-radius: 20px;
    padding: 20px;
}
.captcha-box {
    font-weight: bold;
    font-size: 24px;
    letter-spacing: 5px;
    background: #eee;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
}
</style>
</head>

<body>
<div class="card shadow-lg" style="width: 350px;">
    <h4 class="text-center mb-3">Login Admin</h4>

    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($_GET['error']); ?>
        </div>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Captcha</label>
            <div class="captcha-box mb-2"><?= $captcha; ?></div>
            <input type="text" name="captcha" class="form-control" placeholder="Masukkan captcha" required>
        </div>

        <button type="submit" class="btn btn-primary w-100" style="background:#ff6ec4; border:none;">
            Login
        </button>
    </form>
</div>
</body>
</html>