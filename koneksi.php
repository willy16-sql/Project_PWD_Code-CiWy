<?php
$hostname = "localhost";
$username = "root";
$password = ""; 
//kosong untuk default XAMPP tanpa password
$port = "3306"; 
//port default MySQL 3306
$database = "admin_code"; 
//nama database

$koneksi = new mysqli($hostname, $username, $password, $database, $port);
if ($koneksi->connect_error) {
    die("Connection failed: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8");
?>

<!-- 
alur koneksi.php:
buat koneksi ke database pake mysqli
parameter koneksi: hostname, username, password, database, port
hasilnya disimpan di variabel $koneksi
cek apakah koneksi berhasil, kalo gagal tampilkan pesan error dan hentikan script
set charset ke utf8 agar aman untuk karakter khusus -->

