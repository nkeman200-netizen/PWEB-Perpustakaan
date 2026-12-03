<?php 

require_once("koneksi.php");

$username="admin";
$pass="1212";
$nama_lengkap="adninisTraktor";

$passHash=password_hash($pass,PASSWORD_DEFAULT);

$sql="insert into users (username, password, nama_lengkap) values (?,?,?)";

$stmt=mysqli_prepare($koneksi,$sql);

mysqli_stmt_bind_param($stmt,"sss",$username,$passHash,$nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    // echo "User '". htmlspecialchars($username) . "' berhasil dibuat!";
    header("Location:index.php?status=sukses&pesan=Akun admin berhasil dibuat");
}else{
    // echo "User '". htmlspecialchars($username) . "' gagal dibuat!";    
    $error=mysqli_stmt_error($stmt);
    header("Location:index.php?status=gagal&pesan=Akun admin gagal dibuat: $error");
}