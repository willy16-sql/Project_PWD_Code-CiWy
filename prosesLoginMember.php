<?php
session_start();
include 'koneksi.php';

// ---- tambahan sistem streak ----
include 'streak_functions.php';
// -------------------------------
/* cek apakah halaman diakses dengan metode POST, jika tidak arahkan ke halaman login admin 
 * hanya bisa dijalankan kl ada data yg dikirim dr form login
 * klo diakses langsung pake GET atau tanpa data, langsung diarahkan ke login admin
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    //validasi sederhana, pastikan field tidak kosong sebelum query ke database
    if (empty($username) || empty($password)) {
        header("Location: halaman_login.php?error=Username dan password harus diisi");
        exit;
    }
    //mencari data user berdasarkan username yg diinputkan
    $stmt = $koneksi->prepare("SELECT id, username, password FROM member WHERE username = ?");
    //bind_param("s", $username) mengikat variabel $username ke placeholder, "s" berarti string
    $stmt->bind_param("s", $username);
    //jalankan query ke database
    $stmt->execute();
    //ambil hasil query, simpan di variabel $result
    $result = $stmt->get_result();

    //klo num_row ===1, usn ada di database
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc(); //ambil data user sebagai array asosiatif
      
        // password_verify() membandingkan password yang diinputkan dengan hash password di database
        if (password_verify($password, $user['password'])) {
            $_SESSION['member_login'] = true;
            $_SESSION['user_id'] = $user['id']; //disimpan untuk kebutuhan streak
            $_SESSION['username'] = $user['username']; //buat nampilin di navbar

            //update streak user setiap kali login berhasil
            updateUserStreak($user['id'], $koneksi);

            //klo username ada tapi password ga cocok
            header("Location: index.php");
            exit;
        } else {
            header("Location: halaman_login.php?error=Password salah");
            exit;
        }
    } else {
        //klo username tidak ditemukan di database
        header("Location: halaman_login.php?error=Username tidak ditemukan");
        exit;
    }
} else { 
    //kalo halaman diakses langsung tanpa metode POST, langsung arahkan ke login
    header("Location: halaman_login.php");
    exit;
}
