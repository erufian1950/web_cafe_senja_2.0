<?php
session_start();
include 'koneksi.php';

$sql = "SELECT m.id_menu, m.nama_menu, m.harga, m.gambar, k.nama_kategori
        FROM menu m
        JOIN kategori k ON m.id_kategori = k.id_kategori
        ORDER BY m.id_menu DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Cafe Senja</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Café Senja</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" class="btn btn-primary" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" class="btn btn-primary" href="home.php">Home</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Menu Section -->
<div class="container mt-4">
    <h2 class="text-center mb-4">Daftar Menu</h2>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="/cafe_senja/assets/img/<?= $row['gambar']; ?>"
                    alt="<?= htmlspecialchars($row['nama_menu']); ?>"
                    style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= htmlspecialchars($row['nama_menu']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($row['nama_kategori']) ?></p>
                    <h5 class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h5>
                    <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20<?= urlencode($row['nama_menu']) ?>" class="btn btn-warning mt-2">Pesan</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
