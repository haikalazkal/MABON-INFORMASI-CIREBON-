<?php
include "koneksi.php";

$id = $_POST['id'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];
$kategori = $_POST['kategori'];
$status = $_POST['status'];

// ambil data lama
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id_artikel='$id'"));

if($_FILES['gambar']['name'] != ""){
    $file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $namaBaru = time()."_".$file;
    move_uploaded_file($tmp, "uploads/".$namaBaru);

    // hapus gambar lama jika ada
    if(!empty($data['gambar']) && file_exists("uploads/".$data['gambar'])){
        unlink("uploads/".$data['gambar']);
    }

    mysqli_query($conn, "UPDATE artikel SET 
        judul='$judul',
        isi='$isi',
        id_kategori='$kategori',
        status='$status',
        gambar='$namaBaru'
    WHERE id_artikel='$id'");

}else{
    mysqli_query($conn, "UPDATE artikel SET 
        judul='$judul',
        isi='$isi',
        id_kategori='$kategori',
        status='$status'
    WHERE id_artikel='$id'");
}

header("Location: index.php?menu=artikel");
exit;
?>