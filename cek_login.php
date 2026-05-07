<?php 
session_start();
require './config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$query = "SELECT * FROM users WHERE username = ?";
$stmt  = $conn->prepare($query);
$stmt->execute([$username]);
$user  = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    if ($password === $user['password']) {

        // Cek status akun — blokir jika masih pending
        if (isset($user['status']) && $user['status'] === 'pending') {
            $_SESSION['error'] = "⏳ Permintaan akun kamu sedang diproses. Harap tunggu persetujuan admin.";
            header("Location: login.php");
            exit;
        }

        // Cek apakah akun ditolak
        if (isset($user['status']) && $user['status'] === 'ditolak') {
            $_SESSION['error'] = "Akun kamu ditolak oleh admin. Hubungi admin untuk informasi lebih lanjut.";
            header("Location: login.php");
            exit;
        }

        // Login berhasil — simpan session
        $_SESSION['user'] = [
            'id_user'  => $user['id_user'],
            'username' => $user['username'],
            'role'     => $user['role']
        ];

        if ($user['role'] === 'admin') {
            header("Location: admin/admin.php");
        } else {
            header("Location: index.php");
        }
        exit;

    } else {
        $_SESSION['error'] = "Password yang kamu masukkan salah.";
        header("Location: login.php");
    }
} else {
    $_SESSION['error'] = "Username tidak ditemukan.";
    header("Location: login.php");
}
exit;
?>