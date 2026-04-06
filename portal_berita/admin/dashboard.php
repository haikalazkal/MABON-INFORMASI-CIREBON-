<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
html, body {
    height: 100%;
}

body {
    background:  #ffffff;
;
    display: flex;
    flex-direction: column;
    margin: 0;
}

.main-content {
    flex: 1;
}

/* NAVBAR */
.navbar {
    background:   #000080;
;
}

.navbar-brand {
    font-weight: bold;
    color: white !important;
}

.nav-link {
    color: white !important;
}

/* CARD */
.card {
    border-radius: 15px;
}

table.dataTable thead {
    background:   #000080;
    color: white;
}

table.dataTable tbody tr:hover {
    background-color: #0743dc;
}

</style>
</head>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<body>

<!-- 🔵 NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=kategori">Kategori</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=trending">Trending/Populer</a>
        </li>

        <!-- FIX DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="beritaDropdown" role="button" data-bs-toggle="dropdown">
            Semua Artikel
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?menu=artikel">Lihat Semua</a></li>
            <li><a class="dropdown-item" href="index.php?menu=tambah_artikel">Tambah Artikel</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- 🏠 CONTENT -->
<div class="main-content">
    <?php include "menu.php"; ?>
</div>

<?php
include"footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>