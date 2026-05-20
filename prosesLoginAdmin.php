<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query admin (password plaintext, tidak aman – sebaiknya di-hash)
    $stmt = $koneksi->prepare("SELECT id, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        // Bandingkan langsung (karena password plain)
        if ($password === $admin['password']) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            header("Location: admin_login.php?error=Password salah");
            exit;
        }
    } else {
        header("Location: admin_login.php?error=Username tidak ditemukan");
        exit;
    }
} else {
    header("Location: admin_login.php");
    exit;
}
?>
