<?php 
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$pesan = $_GET['pesan'] ?? '';

// Ambil semua user pending (permintaan masuk)
$stmtPending = $conn->prepare("SELECT * FROM users WHERE status = 'pending' ORDER BY id_users ASC");
$stmtPending->execute();
$pending = $stmtPending->fetchAll(PDO::FETCH_ASSOC);

// Ambil semua user yang sudah disetujui/ditolak
$stmtSemua = $conn->prepare("SELECT * FROM users WHERE status != 'pending' ORDER BY id_users ASC");
$stmtSemua->execute();
$semuaUser = $stmtSemua->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
    <link rel="stylesheet" href="./src/admin.css">
    <link rel="stylesheet" href="../src/auth.css">
    <link rel="stylesheet" href="../src/index.css">
</head>
<body>
<div class="container-admin">
    <div class="sidebar">
        <h3>Dashboard Admin</h3>
        <nav>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="kelola.php">Kelola Kontak</a></li>
                <li><a href="manajemen_user.php" class="active">Manajemen User</a></li>
                <li><a href="logoutAdmin.php" class="logout-btn" id="logoutLink">Logout</a></li>
            </ul>
        </nav>
    </div>

    <main>
        <div class="main-header">
            <div>
                <h1>Manajemen User</h1>
                <p class="sub-judul">Kelola permintaan pendaftaran dan akun pengguna</p>
            </div>
            <?php if (count($pending) > 0): ?>
                <div class="badge-pending"><?= count($pending) ?> permintaan baru</div>
            <?php endif; ?>
        </div>

        <!-- Alert -->
        <?php if ($pesan === 'setuju'): ?>
            <div class="alert alert-sukses">✓ Akun berhasil disetujui. User sekarang bisa login.</div>
        <?php elseif ($pesan === 'tolak'): ?>
            <div class="alert alert-sukses">✓ Akun berhasil ditolak.</div>
        <?php elseif ($pesan === 'hapus'): ?>
            <div class="alert alert-sukses">✓ User berhasil dihapus.</div>
        <?php elseif ($pesan === 'error'): ?>
            <div class="alert alert-error">✗ Terjadi kesalahan. Silakan coba lagi.</div>
        <?php endif; ?>

        <!-- ===== PERMINTAAN PENDING ===== -->
        <div class="section-label">
            <span class="dot-label dot-orange"></span>
            Permintaan Pendaftaran
        </div>

        <div class="tabel-wrapper" style="margin-bottom: 32px;">
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="col-aksi-lebar">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pending)): ?>
                        <tr>
                            <td colspan="5" class="kosong">Tidak ada permintaan pendaftaran baru.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($pending as $u): ?>
                            <tr>
                                <td class="col-no"><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td><?= htmlspecialchars($u['role']) ?></td>
                                <td><span class="badge badge-pending-status">⏳ Menunggu</span></td>
                                <td class="col-aksi-lebar">
                                    <form action="proses_user.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $u['id_users'] ?>">
                                        <input type="hidden" name="aksi" value="setuju">
                                        <button type="submit" class="btn-setuju">✓ Setuju</button>
                                    </form>
                                    <button class="btn-tolak-btn" onclick="bukaModalTolak(<?= $u['id_users'] ?>, '<?= addslashes(htmlspecialchars($u['username'])) ?>')">✗ Tolak</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- ===== SEMUA USER ===== -->
        <div class="section-label">
            <span class="dot-label dot-blue"></span>
            Daftar Semua User
        </div>

        <div class="tabel-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($semuaUser)): ?>
                        <tr>
                            <td colspan="5" class="kosong">Belum ada user terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($semuaUser as $u): ?>
                            <tr>
                                <td class="col-no"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['role']) ?></td>
                                <td>
                                    <?php if ($u['status'] === 'aktif'): ?>
                                        <span class="badge badge-aktif">✓ Aktif</span>
                                    <?php elseif ($u['status'] === 'ditolak'): ?>
                                        <span class="badge badge-ditolak">✗ Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge"><?= htmlspecialchars($u['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="col-aksi">
                                    <button class="btn-hapus" onclick="bukaModalHapusUser(<?= $u['id_users'] ?>, '<?= addslashes(htmlspecialchars($u['username'])) ?>')">🗑️ Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal-overlay" id="modalLogout">
        <div class="modal-logout">
            <div class="logout-icon">👋</div>
            <h2>Yakin ingin keluar?</h2>
            <p>Kamu harus login kembali untuk melihat detail kontak.</p>
            <div class="logout-actions">
                <button class="btn-batal-logout" onclick="tutupLogout()">Batal</button>
                <a href="logoutAdmin.php" class="btn-konfirm-logout">Ya, Logout</a>
            </div>
        </div>
    </div>

<!-- ===== MODAL TOLAK ===== -->
<div class="modal-overlay" id="modalTolak">
    <div class="modal modal-kecil">
        <div class="modal-header hapus-header">
            <h2>Tolak Permintaan</h2>
            <button class="modal-close" onclick="tutupModal('modalTolak')">&times;</button>
        </div>
        <form action="proses_user.php" method="POST">
            <input type="hidden" name="aksi" value="tolak">
            <input type="hidden" name="id" id="tolak_id">
            <div class="modal-body">
                <p class="hapus-teks">Tolak permintaan dari <strong id="tolak_nama"></strong>?</p>
                <p class="hapus-sub">User tidak akan bisa login dan statusnya menjadi ditolak.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-batal" onclick="tutupModal('modalTolak')">Batal</button>
                <button type="submit" class="btn-hapus-konfirm">Ya, Tolak</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL HAPUS USER ===== -->
<div class="modal-overlay" id="modalHapusUser">
    <div class="modal modal-kecil">
        <div class="modal-header hapus-header">
            <h2>Hapus User</h2>
            <button class="modal-close" onclick="tutupModal('modalHapusUser')">&times;</button>
        </div>
        <form action="proses_user.php" method="POST">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" id="hapus_user_id">
            <div class="modal-body">
                <p class="hapus-teks">Hapus user <strong id="hapus_user_nama"></strong>?</p>
                <p class="hapus-sub">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-batal" onclick="tutupModal('modalHapusUser')">Batal</button>
                <button type="submit" class="btn-hapus-konfirm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalTolak(id, nama) {
        document.getElementById('tolak_id').value = id;
        document.getElementById('tolak_nama').textContent = nama;
        document.getElementById('modalTolak').classList.add('aktif');
    }
    function bukaModalHapusUser(id, nama) {
        document.getElementById('hapus_user_id').value = id;
        document.getElementById('hapus_user_nama').textContent = nama;
        document.getElementById('modalHapusUser').classList.add('aktif');
    }
    function tutupModal(id) {
        document.getElementById(id).classList.remove('aktif');
    }
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) overlay.classList.remove('aktif');
        });
    });
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 400); }, 3000);
    }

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