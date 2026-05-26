<?php
session_start();
include "koneksi.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">Pesanan Saya</h2>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $grandTotal = 0;
            foreach ($cart as $id_menu => $qty):
                $q = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id_menu'");
                $row = mysqli_fetch_assoc($q);
                $total = $row['harga'] * $qty;
                $grandTotal += $total;
            ?>
            <tr>
                <td><?= $row['nama_menu'] ?></td>
                <td><?= $qty ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                <td>
                    <a href="order-delete.php?id=<?= $id_menu ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3 class="text-end">Total: Rp <?= number_format($grandTotal, 0, ',', '.') ?></h3>

    <a href="home.php" class="btn btn-secondary">Tambah Lagi</a>

    <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20dengan%20total%20Rp%20<?= $grandTotal ?>"
       class="btn btn-success">Checkout via WhatsApp</a>
</div>

</body>
</html>
