<?php
include 'koneksi.php';

/* cek apakah halaman diakses dengan metode POST, jika tidak arahkan ke halaman registrasi
jika diakses langsung tanpa metode POST, langsung arahkan ke registrasi */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    //validasi sederhana, pastikan field tidak kosong sebelum query ke database
    if (empty($username) || empty($password)) {
        header("Location: halaman_regis.php?error=Username dan password harus diisi");
        exit;
    }

    //cek apakah username sudah ada/belum pake prepared statement untuk keamanan (mencegah SQL injection)
    $check = $koneksi->prepare("SELECT id FROM member WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result(); //simpan hasil query agar num_rows bisa dipakai untuk cek keberadaan username

    if ($check->num_rows > 0) {
        //username sudah terdaftar, arahkan kembali ke halaman regis dengan pesan error
        header("Location: halaman_regis.php?error=Username sudah terdaftar");
        exit;
    }
    //tutup statement cek username sebelum lanjut ke proses insert data baru
    $check->close();

    //hash password
    //password_hash() menghasilkan hash yang aman untuk disimpan di database, PASSWORD_DEFAULT
    //password_hash() buat password jaddi hash yang tidak bisa dibaca
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    //password yang disimpan versi hash, bukan versi hasil
    $stmt = $koneksi->prepare("INSERT INTO member (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    //registrasi berhasil atau gagal, arahkan ke halaman login dengan pesan sukses atau kembali ke regis dengan pesan error
    if ($stmt->execute()) {
        header("Location: halaman_login.php?success=Registrasi berhasil, silakan login");
    } else {
        header("Location: halaman_regis.php?error=Registrasi gagal");
    }

    //tutup statement dan koneksi setelah selesai
    $stmt->close();
    $koneksi->close();
} else {
    header("Location: halaman_regis.php");
    exit;
}

