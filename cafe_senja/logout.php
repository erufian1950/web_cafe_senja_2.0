<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Hapus cookie remember me
if (isset($_COOKIE['user_login'])) {
    setcookie("user_login", "", time() - 3600, "/"); 
}

// Redirect kembali ke halaman login
header("Location: login.php");
exit;
?>
