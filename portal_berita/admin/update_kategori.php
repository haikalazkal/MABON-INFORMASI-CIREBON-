<?php
include "koneksi.php";

$id   = $_POST['id'];
$nama = $_POST['nama'];

// ambil data lama
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'"));

if ($_FILES['gambar']['name'] != "") {

    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    // bikin nama unik biar ga ketimpa
    $namaFileBaru = time() . "_" . $file;

    move_uploaded_file($tmp, "uploads/" . $namaFileBaru);

    // hapus gambar lama (opsional tapi bagus)
    if ($data['gambar'] != "" && file_exists("uploads/" . $data['gambar'])) {
        unlink("uploads/" . $data['gambar']);
    }

    mysqli_query($conn, "UPDATE kategori 
        SET nama_kategori='$nama', gambar='$namaFileBaru' 
        WHERE id_kategori='$id'");

} else {

    mysqli_query($conn, "UPDATE kategori 
        SET nama_kategori='$nama' 
        WHERE id_kategori='$id'");
}

// balik ke halaman kategori
header("Location: index.php?menu=kategori");