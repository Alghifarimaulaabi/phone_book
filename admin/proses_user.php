<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manajemen_user.php");
    exit;
}

$aksi = $_POST['aksi'] ?? '';
$id   = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: manajemen_user.php?pesan=error");
    exit;
}

if ($aksi === 'setuju') {
    // Ubah status menjadi aktif
    $stmt = $conn->prepare("UPDATE users SET status = 'aktif' WHERE id_users = ?");
    $ok   = $stmt->execute([$id]);
    header("Location: manajemen_user.php?pesan=" . ($ok ? 'setuju' : 'error'));

} elseif ($aksi === 'tolak') {
    // Ubah status menjadi ditolak
    $stmt = $conn->prepare("UPDATE users SET status = 'ditolak' WHERE id_users = ?");
    $ok   = $stmt->execute([$id]);
    header("Location: manajemen_user.php?pesan=" . ($ok ? 'tolak' : 'error'));

} elseif ($aksi === 'hapus') {
    // Hapus user permanen
    $stmt = $conn->prepare("DELETE FROM users WHERE id_users = ?");
    $ok   = $stmt->execute([$id]);
    header("Location: manajemen_user.php?pesan=" . ($ok ? 'hapus' : 'error'));

} else {
    header("Location: manajemen_user.php?pesan=error");
}
exit;
?>