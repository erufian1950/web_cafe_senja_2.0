<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_menu     = $_POST['nama_menu'];
    $harga         = $_POST['harga'];
    $id_kategori   = $_POST['id_kategori'];

    // ---- PROSES UPLOAD GAMBAR ---- //
    $nama_file_asli = basename($_FILES["gambar"]["name"]);
    $nama_file_fix = str_replace(" ", "_", $nama_file_asli);
    $nama_file = time() . "_" . $nama_file_fix;

    $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/cafe_senja/assets/img/";
    $target_file = $target_dir . $nama_file;

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        
        $sql = "INSERT INTO menu (nama_menu, harga, id_kategori, gambar)
                VALUES ('$nama_menu', '$harga', '$id_kategori', '$nama_file')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Menu berhasil ditambahkan');
                    window.location='../menu.php';
                  </script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

    } else {
        echo "<script>
                alert('Gagal upload gambar!');
                window.location='../menu-add.php';
              </script>";
    }
}
?>
