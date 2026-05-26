<?php
include 'koneksi.php';

session_start();

// Jika cookie tersedia, otomatis login tanpa input
if (isset($_COOKIE['user_login'])) {
    $_SESSION['username'] = $_COOKIE['user_login'];
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $_SESSION['username'] = $username;

        if (!empty($_POST['remember'])) {
            setcookie("user_login", $username, 0, "/"); 
        }

        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Cafe Senja</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body background=>

<div class="d-flex justify-content-center align-items-center vh-100"
     style="background: url('biji.JPG') no-repeat center center; background-size: cover;">

    <div class="card shadow-lg p-4" style="width: 350px; background-color: rgba(231, 223, 223, 1);">
        <h5 class="text-center mb-4">Login Cafe Senja</h5>

        <form method="post">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

</body>
</html>
