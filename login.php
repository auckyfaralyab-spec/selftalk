<?php
include 'includes/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SelfTalk</title>
    <link rel="stylesheet" href="asets/css/login.css">
</head>
<body>

    <div class="login-container">
        
        <div class="logo-area">
            <img src="https://via.placeholder.com/40x40.png?text=🌱" alt="Logo">
        </div>
        
        <h2>Selamat Datang</h2>
        <p class="subtitle">Masuk ke SelfTalk Skomda</p>

        <form action="proses_login.php" method="POST">
            
            <div class="input-group">
                <label><span>✉️</span> Email Siswa</label>
                <input type="email" name="email" placeholder="nama@student.telkom-sda.sch.id" required>
            </div>

            <div class="input-group">
                <label><span>🔒</span> Kata Sandi</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="action-row">
                <label>
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                <a href="lupa_sandi.php" class="lupa-sandi">Lupa sandi?</a>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang →</button>
        </form>

        <div class="footer-text">
            Belum punya akun? <a href="register.php">Daftar Sekarang</a>
            <a href="#" class="admin-link">MASUK SEBAGAI ADMIN (DEMO)</a>
        </div>

    </div>

</body>
</html>