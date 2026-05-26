<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM menu WHERE id_menu = '$id'";
$query = mysqli_query($conn, $sql);

if ($query) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}

