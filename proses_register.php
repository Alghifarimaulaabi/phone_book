<?php
session_start();
require './config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

$username         = trim($_POST['username'] ?? '');
$password         = trim($_POST['password'] ?? '');
$konfirm_password = trim($_POST['konfirm_password'] ?? '');

// Validasi kosong
if ($username === '' || $password === '' || $konfirm_password === '') {
    $_SESSION['error'] = "Semua field wajib diisi.";
    header("Location: register.php");
    exit;
}

// Validasi panjang password
if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal 6 karakter.";
    header("Location: register.php");
    exit;
}

// Validasi konfirmasi password
if ($password !== $konfirm_password) {
    $_SESSION['error'] = "Password dan konfirmasi password tidak cocok.";
    header("Location: register.php");
    exit;
}

// Cek username sudah ada
$cek = $conn->prepare("SELECT id_users FROM users WHERE username = ?");
$cek->execute([$username]);
if ($cek->fetch()) {
    $_SESSION['error'] = "Username sudah digunakan, coba yang lain.";
    header("Location: register.php");
    exit;
}

// Simpan user dengan status 'pending' dan role 'user'
// Kolom yang dibutuhkan: username, password, role, status
$sql  = "INSERT INTO users (username, password, role, status) VALUES (?, ?, 'user', 'pending')";
$stmt = $conn->prepare($sql);

if ($stmt->execute([$username, $password])) {
    $_SESSION['success'] = "Pendaftaran berhasil! Akun kamu sedang menunggu persetujuan admin.";
    header("Location: login.php");
} else {
    $_SESSION['error'] = "Terjadi kesalahan, silakan coba lagi.";
    header("Location: register.php");
}
exit;
?>