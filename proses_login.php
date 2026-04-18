<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi sudah benar

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Cari admin di database
// Contoh jika nama tabelmu sebenarnya adalah 'user'
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);
    $_SESSION['user'] = $data['username'];
    $_SESSION['status'] = "login";
    header("location:index.php"); // Jika benar, masuk ke dashboard
} else {
    header("location:login.php?pesan=gagal"); // Jika salah, balik ke login
}
?>