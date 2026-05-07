<?php
session_start();
require './config/koneksi.php';
?>
<?php
$query = "SELECT * FROM kontak";
$stmt = $conn->prepare($query);
$stmt->execute();
$kontak = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phonebook</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="./src/index.css">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="nav-brand">
            <span class="nav-icon"></span>
            <h3>Phonebook</h3>
        </div>
        <div class="nav-actions">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="nav-greeting"> Halo, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
                <a href="logout.php" class="btn-logout" id="logoutLink">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <div class="hero">
        <div class="hero-content">
            <h1>Daftar Kontak</h1>
            <p>Temukan dan lihat detail kontak yang tersimpan di phonebook.</p>
        </div>
        <div class="hero-decoration">
            <div class="hero-circle hc1"></div>
            <div class="hero-circle hc2"></div>
        </div>
    </div>

    <!-- ===== KONTEN UTAMA ===== -->
    <div class="page-container">

        <!-- Info jumlah kontak -->
        <div class="kontak-meta">
            <span class="meta-count"><?= count($kontak) ?> Kontak</span>
            <?php if (!isset($_SESSION['user'])): ?>
                <span class="meta-hint">💡 Login untuk melihat detail kontak</span>
            <?php endif; ?>
        </div>

        <!-- Tabel kontak -->
        <div class="tabel-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-foto">Foto</th>
                        <th>Nama</th>
                        <th class="col-aksi-user">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kontak)): ?>
                        <tr>
                            <td colspan="4" class="kosong">Belum ada kontak tersimpan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($kontak as $k): ?>
                            <tr>
                                <td class="col-no"><?= $no++ ?></td>
                                <td class="col-foto">
                                    <?php if (!empty($k['gambar'])): ?>
                                        <img src="./uploads/<?= htmlspecialchars($k['gambar']) ?>"
                                             alt="<?= htmlspecialchars($k['nama']) ?>"
                                             class="foto-tabel">
                                    <?php else: ?>
                                        <div class="foto-placeholder">
                                            <?= strtoupper(substr($k['nama'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="nama-kontak"><?= htmlspecialchars($k['nama']) ?></td>
                                <td class="col-aksi-user">
                                    <?php if (isset($_SESSION['user'])): ?>
                                        <button
                                            class="btn-detail"
                                            data-nama="<?= htmlspecialchars($k['nama']) ?>"
                                            data-hp="<?= htmlspecialchars($k['no_hp']) ?>"
                                            data-alamat="<?= htmlspecialchars($k['alamat'] ?? '') ?>"
                                            data-gambar="<?= htmlspecialchars($k['gambar'] ?? '') ?>">
                                            Lihat Detail
                                        </button>
                                    <?php else: ?>
                                        <span class="btn-detail-lock" id="belum_login" style="cursor: pointer;">🔒 lihat detail</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== MODAL DETAIL ===== -->
    <div class="modal-overlay" id="modalDetail">
        <div class="modal-detail">
            <button class="modal-close-detail" onclick="tutupDetail()">&times;</button>

            <!-- Foto besar -->
            <div class="detail-foto-wrap">
                <img id="detail-img" src="" alt="Foto Kontak">
                <div class="detail-avatar" id="detail-avatar"></div>
            </div>

            <!-- Info -->
            <div class="detail-info">
                <h2 id="detail-nama"></h2>
                <div class="detail-row">
                    <span class="detail-icon"></span>
                    <span id="detail-hp"></span>
                </div>
                <div class="detail-row" id="detail-alamat-row" style="display:none;">
                    <span class="detail-icon">📍</span>
                    <span id="detail-alamat"></span>
                </div>
            </div>

            <button class="btn-tutup-detail" onclick="tutupDetail()">Tutup</button>
        </div>
    </div>

    <!-- ===== MODAL LOGOUT ===== -->
    <div class="modal-overlay" id="modalLogout">
        <div class="modal-logout">
            <div class="logout-icon">👋</div>
            <h2>Yakin ingin keluar?</h2>
            <p>Kamu harus login kembali untuk melihat detail kontak.</p>
            <div class="logout-actions">
                <button class="btn-batal-logout" onclick="tutupLogout()">Batal</button>
                <a href="logout.php" class="btn-konfirm-logout">Ya, Logout</a>
            </div>
        </div>
    </div>

    <div class="popup-not-login" id="popupBelumLogin">
    <div class="popup-container">
        <div class="popup-icon">🔒</div>
        <h3>Perlu Login Dulu</h3>
        <p>Harus login terlebih dahulu untuk melihat detail kontak.</p>
        <a href="login.php">
        <button class="popup-tutup-btn" onclick="tutupPopupLogin()">OK, Mengerti</button>
        </a>
    </div>
</div>

    <?php require './layouts/footer.php' ?>

    <script>
        // ===== MODAL DETAIL =====
        document.querySelectorAll('.btn-detail').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const nama   = this.getAttribute('data-nama');
                const hp     = this.getAttribute('data-hp');
                const alamat = this.getAttribute('data-alamat');
                const gambar = this.getAttribute('data-gambar');

                document.getElementById('detail-nama').textContent = nama;
                document.getElementById('detail-hp').textContent   = hp;
                
                // Tampilkan alamat jika ada
                const alamatRow = document.getElementById('detail-alamat-row');
                const detailAlamat = document.getElementById('detail-alamat');
                if (alamat && alamat !== '') {
                    detailAlamat.textContent = alamat;
                    alamatRow.style.display = 'block';
                } else {
                    alamatRow.style.display = 'none';
                }

                const img    = document.getElementById('detail-img');
                const avatar = document.getElementById('detail-avatar');

                if (gambar && gambar !== '') {
                    img.src             = './uploads/' + gambar;
                    img.style.display   = 'block';
                    avatar.style.display = 'none';
                } else {
                    img.style.display   = 'none';
                    avatar.style.display = 'flex';
                    avatar.textContent  = nama.charAt(0).toUpperCase();
                }

                document.getElementById('modalDetail').classList.add('aktif');
            });
        });

        function tutupDetail() {
            document.getElementById('modalDetail').classList.remove('aktif');
        }

        // ===== MODAL LOGOUT =====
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

         function tampilkanPopupBelumLogin() {
        document.getElementById('popupBelumLogin').classList.add('aktif');
    }
    
    function tutupPopupLogin() {
        document.getElementById('popupBelumLogin').classList.remove('aktif');
    }
    
    const tombolBelumLogin = document.getElementById('belum_login');
    if (tombolBelumLogin) {
        tombolBelumLogin.addEventListener('click', function(e) {
            tampilkanPopupBelumLogin();
        });
    }
    
    // Tutup popup jika klik overlay
    document.getElementById('popupBelumLogin').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('aktif');
        }
    });
    </script>
</body>
</html>