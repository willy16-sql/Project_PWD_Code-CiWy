<?php
//mulai sesi agar data yg disimpan bisa diakses dan dimanipulasi
session_start(); 

// menghapus semua variabel yg disimpan di dalam sesi
session_unset(); 
// menghancurkan sesi, menghapus semua data sesi dr server
session_destroy(); 
// setelah dihapus, akan mengalihkan pengguna ke halaman login
header("Location: halaman_login.php");

// menghentikan eksekusi script, agar ga ada kode lain yg dijalankan setelah header()
exit; 
?>
