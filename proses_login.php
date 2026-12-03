<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

require_once("koneksi.php");

$input_username = trim($_POST['username'] ?? "");
$input_pass     = $_POST['password'] ?? "";

$sql = "select id, username, password, nama_lengkap from users where username=?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $input_username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($user && password_verify($input_pass, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id']      = $user['id'];
    $_SESSION['username']     = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: index.php");
    exit;
} else {
    $_SESSION['login_error'] = "username atau password salah";
    header("Location: login.php");
    exit;
}