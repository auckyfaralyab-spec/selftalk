<?php
session_start();
include 'includes/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) > 0) {
    $data = mysqli_fetch_assoc($hasil);
    
    $_SESSION['nama'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['status'] = "login";
    
    header("location:dashboard.php");
} else {
    header("location:login.php?pesan=gagal");
}
?>