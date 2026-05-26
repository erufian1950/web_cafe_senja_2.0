<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// koneksi (naik 1 folder)
include '../koneksi.php';

// pastikan form dipanggil melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses langsung tidak diperbolehkan.");
}

$id_menu     = $_POST['id_menu'];
$nama_menu   = $_POST['nama_menu'];
$harga       = $_POST['harga'];
$id_kategori = $_POST['id_kategori'];

$gambar_baru = $_FILES['gambar']['name'];
$tmp_name    = $_FILES['gambar']['tmp_name'];

// Ambil gambar lama
$q = mysqli_query($conn, "SELECT gambar FROM menu WHERE id_menu='$id_menu'");
$d = mysqli_fetch_assoc($q);
$gambar_lama = $d['gambar'];

if ($gambar_baru != "") {

    if (file_exists("../assets/img/" . $gambar_lama)) {
        unlink("../assets/img/" . $gambar_lama);
    }

    $ext = pathinfo($gambar_baru, PATHINFO_EXTENSION);
    $file_name = "menu_" . time() . "." . $ext;

    move_uploaded_file($tmp_name, "../assets/img/" . $file_name);

    $sql = "UPDATE menu SET 
            nama_menu='$nama_menu',
            harga='$harga',
            id_kategori='$id_kategori',
            gambar='$file_name'
            WHERE id_menu='$id_menu'";
} else {

    $sql = "UPDATE menu SET 
            nama_menu='$nama_menu',
            harga='$harga',
            id_kategori='$id_kategori'
            WHERE id_menu='$id_menu'";
}

mysqli_query($conn, $sql);

header("Location: ../menu.php");
exit;
