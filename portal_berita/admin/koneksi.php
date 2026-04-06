<?php
$conn = mysqli_connect("localhost", "root", "", "mabon");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>