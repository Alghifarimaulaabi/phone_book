<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="./src/auth.css">
</head>
<body>
    <div class="auth-wrapper">
        <!-- Panel kiri — dekorasi -->
        <div class="auth-panel">
            <div class="panel-content">
                <div class="panel-logo"></div>
                <h2>Kelola Kontak<br>dengan Mudah</h2>
                <p>Website Kontak Murid SMKN1CISARUA</p>
            </div>
            <div class="panel-circles">
                <div class="circle c1"></div>
                <div class="circle c2"></div>
                <div class="circle c3"></div>
            </div>
        </div>

        <!-- Panel kanan — form -->
        <div class="auth-form-side">
            <a href="index.php" class="back-link">← Kembali ke Beranda</a>

            <div class="auth-box">
                <h1>Selamat Datang</h1>
                <p class="auth-sub">Masuk ke akun kamu untuk melanjutkan</p>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="auth-alert">
                         <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="auth-alert auth-alert-sukses">
                        ✓ <?= htmlspecialchars($_SESSION['success']); ?>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <form action="cek_login.php" method="POST" class="auth-form">
                    <div class="field-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Masukkan username kamu" required>
                    </div>
                    <div class="field-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password kamu" required>
                    </div>
                    <button type="submit" class="auth-btn">Masuk</button>
                </form>

                <p class="auth-switch">
                    Belum punya akun? <a href="register.php">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>