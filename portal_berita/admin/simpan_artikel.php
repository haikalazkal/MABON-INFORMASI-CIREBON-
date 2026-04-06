<?php
include "koneksi.php";

$judul    = $_POST['judul'];
$isi      = $_POST['isi'];
$kategori = $_POST['kategori'];
$status   = $_POST['status'];

// upload gambar
$file = $_FILES['gambar']['name'];
$tmp  = $_FILES['gambar']['tmp_name'];

// buat nama unik
$namaBaru = time() . "_" . $file;

// pindahkan file
move_uploaded_file($tmp, "uploads/" . $namaBaru);

// insert ke database
mysqli_query($conn, "INSERT INTO artikel 
(judul, isi, gambar, id_kategori, status, views) 
VALUES 
('$judul','$isi','$namaBaru','$kategori','$status',0)");

// redirect
header("Location: index.php?menu=artikel");
?>