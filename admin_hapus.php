<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'] ?? 0;

// Konfirmasi penghapusan bisa via GET dengan konfirmasi JS (sudah di dashboard)
$stmt = $koneksi->prepare("DELETE FROM member WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: admin_dashboard.php?pesan=berhasil_hapus");
} else {
    header("Location: admin_dashboard.php?pesan=gagal_hapus");
}
$stmt->close();
?>
