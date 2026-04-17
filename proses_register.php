<?php
include 'includes/koneksi.php';

// ambil data dr form daftar
$nama = $_POST['nama_lengkap'];
$email = $_POST['email'];
$pass = $_POST['password'];


$query = "INSERT INTO user (email, password, nama_lengkap, role, status) 
          VALUES ('$email', '$pass', '$nama', 'siswa', 'aktif')";

if (mysqli_query($koneksi, $query)) {
    // kl sukses lgsg lempar ke login biar dia nyoba login
    header("location:login.php?pesan=berhasil_daftar");
} else {
    // kl gagal munculin errornya
    echo "gagal daftar nih: " . mysqli_error($koneksi);
}
?>