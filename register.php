<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="./src/auth.css">
</head>
<body>
    <div class="auth-wrapper">
        <!-- Panel kiri — dekorasi -->
        <div class="auth-panel">
            <div class="panel-content">
                <div class="panel-logo"></div>
                <h2>Bergabung<br>Bersama Kami</h2>
                <p>Buat akun gratis.</p>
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
                <h1>Buat Akun Baru</h1>
                <p class="auth-sub">Isi data di bawah untuk mendaftar</p>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="auth-alert">
                        ⚠️ <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <form action="proses_register.php" method="POST" class="auth-form">
                    <div class="field-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Buat username unik kamu" required>
                    </div>
                    <div class="field-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="field-group">
                        <label for="konfirm_password">Konfirmasi Password</label>
                        <input type="password" id="konfirm_password" name="konfirm_password" placeholder="Ulangi password kamu" required>
                    </div>
                    <button type="submit" class="auth-btn">Daftar Sekarang</button>
                </form>

                <p class="auth-switch">
                    Sudah punya akun? <a href="login.php">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>