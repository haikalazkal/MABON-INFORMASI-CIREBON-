<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id_artikel='$id'"));

unlink("uploads/".$data['gambar']);

mysqli_query($conn, "DELETE FROM artikel WHERE id_artikel='$id'");

header("Location: index.php?menu=artikel");