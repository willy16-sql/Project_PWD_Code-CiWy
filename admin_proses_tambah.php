<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}
include 'koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (empty($username) || empty($password)) {
    header("Location: admin_tambah.php?error=Semua field harus diisi");
    exit;
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare("INSERT INTO member (username, password, streak, last_streak_date) VALUES (?, ?, 0, NULL)");
$stmt->bind_param("ss", $username, $hashed);

if ($stmt->execute()) {
    header("Location: admin_dashboard.php?pesan=berhasil_tambah");
} else {
    header("Location: admin_tambah.php?error=Gagal menyimpan data");
}
$stmt->close();
?>
