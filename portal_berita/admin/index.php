<?php
session_start();

// cek apakah sudah login
if (isset($_SESSION['login'])) {
    include "dashboard.php";
} else {
    include "login.php";
}
?>