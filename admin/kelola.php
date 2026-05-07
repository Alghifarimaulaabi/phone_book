<?php 
    session_start();
    if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';
?>
<?php
// Handle pesan sukses/error dari redirect
$pesan = '';
if (isset($_GET['pesan'])) {
    $pesan = $_GET['pesan'];
}

$query = "SELECT * FROM kontak ORDER BY id_kontak ASC";
$stmt = $conn->prepare($query);
$stmt->execute();
$kontak = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kontak</title>
    <link rel="stylesheet" href="./src/admin.css">
    <link rel="stylesheet" href="../src/index.css">
</head>
<body>
    <div class="container-admin">
        <div class="sidebar">
            <h3>Kelola Kontak</h3>
            <nav>
                <ul>
                    <li><a href="admin.php">Dashboard</a></li>
                    <li><a href="kelola.php" class="active">Kelola Kontak</a></li>
                    <li><a href="manajemen_user.php">Manajemen Kontak</a></li>
                    <li><a href="logoutAdmin.php" class="logout-btn" id="logoutLink">Logout</a></li>
                </ul>
            </nav>
        </div>

        <main>
            <div class="main-header">
                <h1>Kelola Kontak</h1>
                <button class="btn-tambah" onclick="bukaModalTambah()">
                    <span class="plus-icon">+</span> Tambah Kontak
                </button>
            </div>

            <?php if ($pesan === 'tambah'): ?>
                <div class="alert alert-sukses">✓ Kontak berhasil ditambahkan.</div>
            <?php elseif ($pesan === 'edit'): ?>
                <div class="alert alert-sukses">✓ Kontak berhasil diperbarui.</div>
            <?php elseif ($pesan === 'hapus'): ?>
                <div class="alert alert-sukses">✓ Kontak berhasil dihapus.</div>
            <?php elseif ($pesan === 'error'): ?>
                <div class="alert alert-error">✗ Terjadi kesalahan. Silakan coba lagi.</div>
            <?php endif; ?>

            <div class="tabel-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kontak)): ?>
                            <tr>
                                <td colspan="5" class="kosong">Belum ada data kontak.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php foreach ($kontak as $k): ?>
                                <tr>
                                    <td class="col-no"><?= $no++ ?></td>
                                    <td class="col-gambar">
                                        <?php if (!empty($k['gambar']) && file_exists('../uploads/' . $k['gambar'])): ?>
                                            <img src="../uploads/<?= htmlspecialchars($k['gambar']) ?>" 
                                                 alt="Gambar <?= htmlspecialchars($k['nama']) ?>" 
                                                 class="tabel-gambar">
                                        <?php else: ?>
                                            <div class="no-gambar">-</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($k['nama']) ?></td>
                                    <td><?= htmlspecialchars($k['no_hp']) ?></td>
                                    <td><?= htmlspecialchars($k['alamat'] ?? '-') ?></td>
                                    <td class="col-aksi">
                                        <button class="btn-edit" onclick="bukaModalEdit(<?= $k['id_kontak'] ?>, '<?= addslashes(htmlspecialchars($k['nama'])) ?>', '<?= addslashes(htmlspecialchars($k['no_hp'])) ?>', '<?= addslashes(htmlspecialchars($k['alamat'] ?? '')) ?>', '<?= addslashes($k['gambar']) ?>')">
                                            ✏️ Edit
                                        </button>
                                        <button class="btn-hapus" onclick="konfirmasiHapus(<?= $k['id_kontak'] ?>, '<?= addslashes(htmlspecialchars($k['nama'])) ?>')">
                                            🗑️ Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- ===== MODAL TAMBAH ===== -->
    <div class="modal-overlay" id="modalTambah">
        <div class="modal">
            <div class="modal-header">
                <h2>Tambah Kontak Baru</h2>
                <button class="modal-close" onclick="tutupModal('modalTambah')">&times;</button>
            </div>
            <form action="proses_kontak.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="tambah">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_tambah">Nama Lengkap</label>
                        <input type="text" id="nama_tambah" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label for="nohp_tambah">Nomor HP</label>
                        <input type="text" id="nohp_tambah" name="no_hp" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat_tambah">Alamat</label>
                        <textarea id="alamat_tambah" name="alamat" placeholder="Masukkan alamat" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="gambar_tambah">Foto/Gambar</label>
                        <input type="file" id="gambar_tambah" name="gambar" accept="image/*" onchange="previewImageTambah(this)">
                        <div id="preview-tambah" class="preview-container" style="display:none; margin-top: 10px;">
                            <img id="preview-img-tambah" class="preview-img" alt="Preview">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-batal" onclick="tutupModal('modalTambah')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MODAL EDIT ===== -->
    <div class="modal-overlay" id="modalEdit">
        <div class="modal">
            <div class="modal-header">
                <h2>Edit Kontak</h2>
                <button class="modal-close" onclick="tutupModal('modalEdit')">&times;</button>
            </div>
            <form action="proses_kontak.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_edit">Nama Lengkap</label>
                        <input type="text" id="nama_edit" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label for="nohp_edit">Nomor HP</label>
                        <input type="text" id="nohp_edit" name="no_hp" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat_edit">Alamat</label>
                        <textarea id="alamat_edit" name="alamat" placeholder="Masukkan alamat" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="gambar_edit">Foto/Gambar (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" id="gambar_edit" name="gambar" accept="image/*" onchange="previewImageEdit(this)">
                        <div id="preview-edit" class="preview-container" style="margin-top: 10px;">
                            <img id="preview-img-edit" class="preview-img" alt="Preview">
                            <input type="hidden" id="gambar_lama" name="gambar_lama">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-batal" onclick="tutupModal('modalEdit')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MODAL KONFIRMASI HAPUS ===== -->
    <div class="modal-overlay" id="modalHapus">
        <div class="modal modal-kecil">
            <div class="modal-header hapus-header">
                <h2>Konfirmasi Hapus</h2>
                <button class="modal-close" onclick="tutupModal('modalHapus')">&times;</button>
            </div>
            <form action="proses_kontak.php" method="POST">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" id="hapus_id">
                <div class="modal-body">
                    <p class="hapus-teks">Apakah kamu yakin ingin menghapus kontak <strong id="hapus_nama"></strong>?</p>
                    <p class="hapus-sub">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-batal" onclick="tutupModal('modalHapus')">Batal</button>
                    <button type="submit" class="btn-hapus-konfirm">Ya, Hapus</button>
                </div>
            </form>
        </div>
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
        // Preview gambar untuk tambah
        function previewImageTambah(input) {
            const previewDiv = document.getElementById('preview-tambah');
            const previewImg = document.getElementById('preview-img-tambah');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewDiv.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                previewDiv.style.display = 'none';
                previewImg.src = '';
            }
        }
        
        // Preview gambar untuk edit
        function previewImageEdit(input) {
            const previewImg = document.getElementById('preview-img-edit');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Buka modal tambah
        function bukaModalTambah() {
            document.getElementById('modalTambah').classList.add('aktif');
            // Reset preview
            const previewDiv = document.getElementById('preview-tambah');
            previewDiv.style.display = 'none';
            document.getElementById('gambar_tambah').value = '';
        }
        
        // Buka modal edit dengan data yang sudah ada
        function bukaModalEdit(id, nama, no_hp, alamat, gambar) {
            document.getElementById('edit_id').value = id;
            document.getElementById('nama_edit').value = nama;
            document.getElementById('nohp_edit').value = no_hp;
            document.getElementById('alamat_edit').value = alamat;
            document.getElementById('gambar_lama').value = gambar;
            
            // Tampilkan preview gambar lama jika ada
            const previewImg = document.getElementById('preview-img-edit');
            if (gambar && gambar !== '') {
                previewImg.src = '../uploads/' + gambar;
                previewImg.style.display = 'block';
            } else {
                previewImg.src = '';
                previewImg.style.display = 'none';
            }
            
            document.getElementById('modalEdit').classList.add('aktif');
        }
        
        // Buka modal konfirmasi hapus
        function konfirmasiHapus(id, nama) {
            document.getElementById('hapus_id').value = id;
            document.getElementById('hapus_nama').textContent = nama;
            document.getElementById('modalHapus').classList.add('aktif');
        }
        
        // Tutup modal
        function tutupModal(idModal) {
            document.getElementById(idModal).classList.remove('aktif');
        }
        
        // Tutup modal saat klik overlay di luar
        document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    overlay.classList.remove('aktif');
                }
            });
        });
        
        // Auto-hide alert setelah 3 detik
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            }, 3000);
        }
        
    </script>
</body>
</html>