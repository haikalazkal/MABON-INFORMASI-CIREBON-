<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT artikel.*, kategori.nama_kategori 
    FROM artikel 
    LEFT JOIN kategori ON artikel.id_kategori = kategori.id_kategori
");
?>

<div class="container mt-4">
    <div class="card p-4 shadow">
        <div class="d-flex justify-content-between mb-3">
            <h4>Data Artikel</h4>

        </div>

        <div class="table-responsive">
            <table id="tabelArtikel" class="table table-bordered table-striped w-100">
                <thead 
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Gambar</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['judul']; ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td>
                            <img src="uploads/<?= $row['gambar']; ?>" 
                                 style="width:80px; height:60px; object-fit:cover;">
                        </td>
                        <td><?= $row['views']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <td>
                            <a href="?menu=edit_artikel&id=<?= $row['id_artikel']; ?>" 
                               class="btn btn-warning btn-sm",>Edit</a>
                            <a href="hapus_artikel.php?id=<?= $row['id_artikel']; ?>" 
                               class="btn btn-danger btn-sm" style="background: #d80000"
                               onclick="return confirm('Hapus?')">Hapus</a>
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
    $('#tabelArtikel').DataTable();
});
</script>