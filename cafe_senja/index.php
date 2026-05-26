<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$sql = "SELECT m.id_menu, m.nama_menu, m.harga, m.gambar, k.nama_kategori
        FROM menu m
        JOIN kategori k ON m.id_kategori = k.id_kategori
        ORDER BY m.id_menu DESC";


$result = mysqli_query($conn, $sql);
if ($result === false) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Cafe Senja</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Dashboard Café Senja</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        
        <li class="nav-item">
            <a class="nav-link text-white me-3" href="home.php">Home</a>
        </li>

        <li class="nav-item">
            <a class="nav-link btn btn-success text-white me-2 px-3" href="menu-add.php">+ Tambah Menu</a>
        </li>

        <li class="nav-item">
            <a class="nav-link btn btn-danger text-white px-3" href="logout.php">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
    <h3 class="mb-3 text-center">Daftar Menu</h3>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>
                 <img src="/cafe_senja/assets/img/<?= $row['gambar']; ?>"
                    alt="<?= htmlspecialchars($row['nama_menu']); ?>"
                    style="height: 80px; object-fit: cover;">
                </td>

                <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>

                <td>
                    <a href="menu-edit.php?id=<?= $row['id_menu'] ?>" 
                       class="btn btn-sm btn-primary">
                       ✏️ Edit
                    </a>

                    <a href="menu-delete.php?id=<?= $row['id_menu'] ?>"
                       onclick="return confirm('Yakin ingin menghapus menu ini?');"
                       class="btn btn-sm btn-danger">
                       🗑 Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

