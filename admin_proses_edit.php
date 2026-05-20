<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}
include 'koneksi.php';

$id = $_POST['id'];
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$streak = (int)$_POST['streak'];
$lastDate = $_POST['last_streak_date'] ?: null;

if (empty($username)) {
    header("Location: admin_edit.php?id=$id&error=Username harus diisi");
    exit;
}


if (!empty($password)) {
    // Update password (hash baru)
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $koneksi->prepare("UPDATE member SET username=?, password=?, streak=?, last_streak_date=? WHERE id=?");
    $stmt->bind_param("ssisi", $username, $hashed, $streak, $lastDate, $id);
} else {
    $stmt = $koneksi->prepare("UPDATE member SET username=?, streak=?, last_streak_date=? WHERE id=?");
    $stmt->bind_param("sisi", $username, $streak, $lastDate, $id);
}

if ($stmt->execute()) {
    header("Location: admin_dashboard.php?pesan=berhasil_edit");
} else {
    header("Location: admin_edit.php?id=$id&error=Gagal update");
}
$stmt->close();
?>