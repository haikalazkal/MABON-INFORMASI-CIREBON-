<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container mt-4">

    <div class="card shadow p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Data Kategori</h4>
            
            <div>
                <a href="index.php?menu=dashboard" style="background: #a9ac05;" class="btn btn-secondary me-2">Kembali</a>
                <a href="index.php?menu=tambah_kategori" class="btn btn-primary" style="background: #064f03; border:none;">
                    + Tambah
                </a>
            </div>
        </div>
        

        <div class="table-responsive">
            <table id="tabelKategori" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td>
                            <img src="uploads/<?= $row['gambar']; ?>" 
                                 style="width:80px; height:60px; object-fit:cover; border-radius:8px;">
                        </td>
                        <td>
                            <a href="index.php?menu=edit_kategori&id=<?= $row['id_kategori']; ?>" 
                               class="btn btn-warning btn-sm" >Edit</a>
                            <a href="hapus_kategori.php?id=<?= $row['id_kategori']; ?>" 
                               class="btn btn-danger btn-sm" style="background: #d80000;"
                               onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
$(document).ready(function() {
    $('#tabelKategori').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
    });
});
</script>