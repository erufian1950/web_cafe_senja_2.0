<?php
include 'koneksi.php';

$sql = "SELECT m.id_menu, m.nama_menu, m.harga, m.gambar, k.nama_kategori
        FROM menu m
        JOIN kategori k ON m.id_kategori = k.id_kategori
        ORDER BY m.id_menu DESC
        LIMIT 3";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café Senja - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- HERO / Banner -->
<section class="bg-dark text-white text-center p-5">
    <h1 class="display-4 fw-bold">Selamat Datang di Café Senja</h1>
    <p class="lead">Nikmati suasana hangat sambil menyeruput kopi terbaik</p>
    <a href="menu.php" class="btn btn-warning btn-lg mt-2">Lihat Menu</a>
</section>

<!-- MENU CARD -->
<div class="container mt-5" id="menu">
    <h2 class="text-center mb-4">Menu Favorit Kami</h2>
    <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4 mb-5">
            <div class="card shadow">
             <img src="/cafe_senja/assets/img/<?= $row['gambar']; ?>"
                    alt="<?= htmlspecialchars($row['nama_menu']); ?>"
                    style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= $row['nama_menu'] ?></h5>
                    <p class="card-text">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <a class="btn btn-success"
                       href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20<?= urlencode($row['nama_menu']) ?>">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    <small>&copy; <?= date('Y') ?> Café Senja - All Rights Reserved</small>
</footer>

</body>
</html>
