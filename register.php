<?php

include 'includes/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - SelfTalk</title>
    <link rel="stylesheet" href="asets/css/register.css">
</head>
<body>

    <div class="login-container">
        
        <div class="logo-area">
            <img src="https://via.placeholder.com/40x40.png?text=📝" alt="Logo">
        </div>
        
        <h2>Buat Akun</h2>
        <p class="subtitle">Daftar sebagai siswa Skomda</p>

        <form action="proses_register.php" method="POST">
            
            <div class="input-group">
                <label><span>👤</span> Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="input-group">
                <label><span>✉️</span> Email Siswa</label>
                <input type="email" name="email" placeholder="nama@student.telkom-sda.sch.id" required>
            </div>

            <div class="input-group">
                <label><span>🔒</span> Kata Sandi</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required>
            </div>

            <button type="submit" class="btn-login" style="margin-top: 20px;">Daftar Sekarang →</button>
        </form>

        <div class="footer-text">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>

    </div>
    <p style="text-align: center; color: #bbb; font-size: 10px; margin-top: 20px;">
    🛡️ DATA TERENKRIPSI
</p>

</body>
</html>