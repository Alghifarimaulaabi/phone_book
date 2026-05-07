<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

// Buat folder uploads jika belum ada
$upload_dir = '../uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

function uploadGambar($file, $gambar_lama = null) {
    global $upload_dir;
    
    // Jika tidak ada file yang diupload
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $gambar_lama;
    }
    
    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Validasi tipe file
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }
    
    // Validasi ukuran file (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }
    
    // Generate nama unik
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nama_file = time() . '_' . uniqid() . '.' . $ext;
    $target_path = $upload_dir . $nama_file;
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        // Hapus gambar lama jika ada
        if ($gambar_lama && file_exists($upload_dir . $gambar_lama)) {
            unlink($upload_dir . $gambar_lama);
        }
        return $nama_file;
    }
    
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        // ===== TAMBAH KONTAK =====
        $nama  = trim($_POST['nama'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        
        // Upload gambar
        $gambar = uploadGambar($_FILES['gambar'] ?? null);
        
        if ($gambar === false && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            header("Location: kelola.php?pesan=error");
            exit;
        }

        if ($nama !== '' && $no_hp !== '') {
            $sql  = "INSERT INTO kontak (nama, no_hp, alamat, gambar) VALUES (:nama, :no_hp, :alamat, :gambar)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nama',  $nama);
            $stmt->bindParam(':no_hp', $no_hp);
            $stmt->bindParam(':alamat', $alamat);
            $stmt->bindParam(':gambar', $gambar);

            if ($stmt->execute()) {
                header("Location: kelola.php?pesan=tambah");
            } else {
                header("Location: kelola.php?pesan=error");
            }
        } else {
            header("Location: kelola.php?pesan=error");
        }

    } elseif ($aksi === 'edit') {
        // ===== EDIT KONTAK =====
        $id    = (int)($_POST['id'] ?? 0);
        $nama  = trim($_POST['nama'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $gambar_lama = $_POST['gambar_lama'] ?? null;
        
        // Upload gambar baru
        $gambar = uploadGambar($_FILES['gambar'] ?? null, $gambar_lama);
        
        if ($gambar === false && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            header("Location: kelola.php?pesan=error");
            exit;
        }
        
        // Jika tidak ada gambar baru, gunakan gambar lama
        if ($gambar === null) {
            $gambar = $gambar_lama;
        }

        if ($id > 0 && $nama !== '' && $no_hp !== '') {
            $sql  = "UPDATE kontak SET nama = :nama, no_hp = :no_hp, alamat = :alamat, gambar = :gambar WHERE id_kontak = :id_kontak";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nama',  $nama);
            $stmt->bindParam(':no_hp', $no_hp);
            $stmt->bindParam(':alamat', $alamat);
            $stmt->bindParam(':gambar', $gambar);
            $stmt->bindParam(':id_kontak', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                header("Location: kelola.php?pesan=edit");
            } else {
                header("Location: kelola.php?pesan=error");
            }
        } else {
            header("Location: kelola.php?pesan=error");
        }

    } elseif ($aksi === 'hapus') {
        // ===== HAPUS KONTAK =====
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            // Ambil nama gambar untuk dihapus
            $sql = "SELECT gambar FROM kontak WHERE id_kontak = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $kontak = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Hapus file gambar jika ada
            if ($kontak && !empty($kontak['gambar'])) {
                $gambar_path = '../uploads/' . $kontak['gambar'];
                if (file_exists($gambar_path)) {
                    unlink($gambar_path);
                }
            }
            
            $sql  = "DELETE FROM kontak WHERE id_kontak = :id_kontak";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id_kontak', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                header("Location: kelola.php?pesan=hapus");
            } else {
                header("Location: kelola.php?pesan=error");
            }
        } else {
            header("Location: kelola.php?pesan=error");
        }

    } else {
        header("Location: kelola.php");
    }

} else {
    header("Location: kelola.php");
}
exit;
?>