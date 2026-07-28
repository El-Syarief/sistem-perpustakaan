<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users
                                  WHERE email='$email'
                                  AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Email atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Login Sistem Perpustakaan</title>

<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition login-page">

<div class="login-box">

<div class="card card-outline card-primary">

<div class="card-header text-center">

<h3><b>Sistem Perpustakaan</b></h3>

</div>

<div class="card-body">

<p class="login-box-msg">

Silakan login

</p>

<?php
if (isset($error)) {
    echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<div class="input-group mb-3">

<input
type="email"
name="email"
class="form-control"
placeholder="Email"
required>

<div class="input-group-append">

<div class="input-group-text">

<span class="fas fa-envelope"></span>

</div>

</div>

</div>

<div class="input-group mb-3">

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<div class="input-group-append">

<div class="input-group-text">

<span class="fas fa-lock"></span>

</div>

</div>

</div>

<button
type="submit"
name="login"
class="btn btn-primary btn-block">

Login

</button>

</form>

</div>

</div>

</div>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>

</body>

</html>