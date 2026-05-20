<?php
include 'koneksi.php';
session_start();

/*ngecek apakah user uda login/belum
 *kl udah, langsung redirect ke index
 *kl belum, biarin ttp di halaman login lalu mengakses halaman register
 */
if (isset($_SESSION['member_login'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: -1;
        }
        
        .navbar-custom {
            background: linear-gradient(90deg, #ffa629, #ffa200, #ff9a42, #ff6a00);
        }

        .navbar-brand span { color: #facc15; }
        .nav-link:hover { color: #facc15 !important; transform: translateY(-2px); }
        .register-card {
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            border: 1px solid rgba(255,215,0,0.3);
            max-width: 450px;
            width: 100%;
        }
        .register-card h3 { color: #facc15; }
        .form-control, .input-group-text { background: rgba(255,255,255,0.1); border: none; color: white; }
        .form-control:focus { background: rgba(255,255,255,0.2); border-color: #facc15; box-shadow: 0 0 0 0.2rem rgba(250,204,21,0.25); }
        .btn-register { background: #facc15; color: #0f172a; border-radius: 40px; font-weight: bold; }
        .btn-register:hover { background: #eab308; transform: scale(1.02); }
        .footer {
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 15%, rgba(0,0,0,0.6) 40%, rgba(0,0,0,0.85) 70%, rgba(0,0,0,0.95) 100%);
            padding: 1.2rem;
            text-align: center;
            margin-top: auto;
            color: #cbd5e1;
        }
        .footer span { color: #facc15; }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Code CiWy <span>| Learn Coding</span></a>
        <!-- tombol hamburger buat layar kecil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Menu navigasi (cuma home & login) krn user belum punya akun -->
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="halaman_login.php">Login</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Form Register -->
<div class="container d-flex align-items-center justify-content-center" style="min-height: 70vh; padding: 2rem 0;">
    <div class="register-card p-4 p-md-5">
        <!-- Judul Form Register -->
        <h3 class="text-center mb-4"><i class="bi bi-person-plus-fill me-2"></i> Register Member</h3>
        <!-- error klo usn sudah dipakai -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <!-- Form Register -->
         <!-- data dikirim ke prosesRegisMember.php -->
        <form action="prosesRegisMember.php" method="POST">
            <!-- Input Username -->
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>
            <!-- Input Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <!-- type="password" buat klo ngetik password disembunyikan(titik) -->
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            
            <!-- tombol submit -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn-register">Register <i class="bi bi-arrow-right-circle ms-2"></i></button>
            </div>
            <!-- Link ke halaman login kl uda punya akun -->
            <div class="text-center mt-3">
                <small>Already have an account? <a href="halaman_login.php" class="text-warning">Login here!</a></small>
            </div>
        </form>
    </div>
</div>
<!-- footer -->
<footer class="footer">
    <p>© 2025 <span>Code CiWy</span> | Learn to Code — Easier, Faster, More Fun</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
