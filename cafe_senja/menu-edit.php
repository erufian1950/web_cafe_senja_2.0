<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// ambil id dari index.php
$id = $_GET['id'];

// ambil data menu berdasarkan ID
$q = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id'");
$data = mysqli_fetch_assoc($q);

// ambil kategori untuk dropdown
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Cafe Senja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Edit Menu</a>
    <a href="index.php" class="btn btn-outline-light">Kembali</a>
  </div>
</nav>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Menu - <?= $data['nama_menu'] ?></h4>
        </div>

        <div class="card-body">

            <form action="proses/menu-edit-proses.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_menu" value="<?= $data['id_menu'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control"
                           value="<?= $data['nama_menu'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control"
                           value="<?= $data['harga'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $kat['id_kategori'] ?>"
                                <?= ($kat['id_kategori'] == $data['id_kategori']) ? "selected" : "" ?>>
                                <?= $kat['nama_kategori'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Gambar Lama</label>
                    <img src="uploads/<?= $data['gambar'] ?>" width="150" class="border rounded">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Gambar Baru (opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Biarkan kosong kalau tidak ingin mengganti gambar</small>
                </div>

                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
