<?php 
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
    require '../config/koneksi.php';
?>
<?php
// Total Kontak
$stmtKontak = $conn->prepare("SELECT COUNT(*) AS total FROM kontak");
$stmtKontak->execute();
$totalKontak = $stmtKontak->fetch(PDO::FETCH_ASSOC)['total'];

// Total Admin (role = 'admin')
$stmtAdmin = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'");
$stmtAdmin->execute();
$totalAdmin = $stmtAdmin->fetch(PDO::FETCH_ASSOC)['total'];

// Total User / Pengunjung (role = 'user')
$stmtUser = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
$stmtUser->execute();
$totalUser = $stmtUser->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="./src/admin.css">
    <link rel="stylesheet" href="../src/index.css">
</head>
<body>
    <div class="container-admin">
        <div class="sidebar">
            <h3>Dashboard Admin</h3>
            <nav>
                <ul>
                    <li><a href="admin.php" class="active">Dashboard</a></li>
                    <li><a href="kelola.php">Kelola Kontak</a></li>
                    <li><a href="manajemen_user.php">Manajemen Kontak</a></li>
                    <li><a href="logoutAdmin.php" class="logout-btn" id="logoutLink">Logout</a></li>
                </ul>
            </nav>
        </div>

        <main>
            <div class="main-header">
                <div>
                    <h1>Dashboard</h1>
                    <p class="sub-judul">Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> 👋</p>
                </div>
            </div>

            <!-- Kartu Statistik -->
            <div class="stats-grid">

                <!-- Total Kontak -->
                <div class="stat-card stat-blue">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20V8H4V6Z" fill="currentColor"/>
                            <path d="M4 10H20V12H4V10Z" fill="currentColor"/>
                            <path d="M4 14H14V16H4V14Z" fill="currentColor"/>
                            <path d="M16 14L20 17.5L16 21V14Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total Kontak</span>
                        <span class="stat-angka"><?= $totalKontak ?></span>
                    </div>
                    <a href="kelola.php" class="stat-link">Lihat semua →</a>
                </div>

                <!-- Total Admin -->
                <div class="stat-card stat-purple">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 1L3 5V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V5L12 1Z" fill="currentColor"/>
                            <path d="M12 7.5L15 10.5L12 13.5L9 10.5L12 7.5Z" fill="white"/>
                            <path d="M12 6L8 10L12 14L16 10L12 6Z" fill="white" fill-opacity="0.7"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total Admin</span>
                        <span class="stat-angka"><?= $totalAdmin ?></span>
                    </div>
                    <a href="#" class="stat-link">Lihat semua →</a>
                </div>

                <!-- Total User -->
                <div class="stat-card stat-green">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12Z" fill="currentColor"/>
                            <path d="M12 14C8.13 14 5 16.13 5 19C5 19.55 5.45 20 6 20H18C18.55 20 19 19.55 19 19C19 16.13 15.87 14 12 14Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total Pengunjung</span>
                        <span class="stat-angka"><?= $totalUser ?></span>
                    </div>
                    <a href="#" class="stat-link">Lihat semua →</a>
                </div>

            </div>

            <!-- Info ringkas -->
            <div class="dashboard-info">
                <h2>Ringkasan Sistem</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-dot dot-blue"></span>
                        <span class="info-teks">Total <strong><?= $totalKontak ?></strong> kontak tersimpan di database</span>
                    </div>
                    <div class="info-item">
                        <span class="info-dot dot-purple"></span>
                        <span class="info-teks"><strong><?= $totalAdmin ?></strong> akun admin aktif mengelola sistem</span>
                    </div>
                    <div class="info-item">
                        <span class="info-dot dot-green"></span>
                        <span class="info-teks"><strong><?= $totalUser ?></strong> pengguna terdaftar sebagai pengunjung</span>
                    </div>
                </div>
            </div>

        </main>
    </div>

<div class="modal-overlay" id="modalLogout">
        <div class="modal-logout">
            <div class="logout-icon"></div>
            <h2>Yakin ingin keluar?</h2>
            <p>Kamu harus login kembali untuk melihat detail kontak.</p>
            <div class="logout-actions">
                <button class="btn-batal-logout" onclick="tutupLogout()">Batal</button>
                <a href="logoutAdmin.php" class="btn-konfirm-logout">Ya, Logout</a>
            </div>
        </div>
    </div>

    <script>
        const logoutLink = document.getElementById('logoutLink');
        if (logoutLink) {
            logoutLink.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('modalLogout').classList.add('aktif');
            });
        }

        function tutupLogout() {
            document.getElementById('modalLogout').classList.remove('aktif');
        }

        // Klik overlay tutup modal
        document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) overlay.classList.remove('aktif');
            });
        });
    </script>
</body>
</html>