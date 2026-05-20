<?php
session_start();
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
    <title>Login | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* CSS sama seperti register.php, sesuaikan warna */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #ffa629, #ffa200, #ff9a42, #ff6a00);
        }

        .navbar-brand span {
            color: #facc15;
        }

        .login-card {
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 215, 0, 0.3);
            max-width: 420px;
            width: 100%;
        }

        .login-card h3 {
            color: #facc15;
        }

        .form-control,
        .input-group-text {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #facc15;
            box-shadow: 0 0 0 0.2rem rgba(250, 204, 21, 0.25);
        }

        .btn-login {
            background: #facc15;
            color: #0f172a;
            border-radius: 40px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #eab308;
            transform: scale(1.02);
        }

        .footer {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.2) 15%, rgba(0, 0, 0, 0.6) 40%, rgba(0, 0, 0, 0.85) 70%, rgba(0, 0, 0, 0.95) 100%);
            padding: 1.2rem;
            text-align: center;
            margin-top: auto;
            color: #cbd5e1;
        }

        .footer span {
            color: #facc15;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
     <!-- navbar tetep diatas layar waktu di scroll -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <!-- Logo, diklik utk ke kembali ke halaman utama -->
            <a class="navbar-brand fw-bold" href="index.php">Code CiWy <span>| Learn Coding</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Menu navigasi (home & register) krn user belum login ga ada link lain -->
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="halaman_regis.php">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Form Login -->
    <!--container Bootstrap dengan flexbox untuk memusatkan kartu login secara horizontal & vertikal-->
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 70vh; padding: 2rem 0;">
        <div class="login-card p-4 p-md-5">
            <h3 class="text-center mb-4"><i class="bi bi-box-arrow-in-right me-2"></i> Login Member</h3>

            <!-- Notifikasi error/sukses -->
            <!-- cek apakah ada parameter 'error' di URL, biasanya dikirim dari prosesLoginMember.php jika login gagal -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']) ?></div>
                <!-- cek apakah ada parameter 'success' di URL, biasanya dikirim dari halaman_regis.php setelah registrasi berhasil -->
            <?php elseif (isset($_GET['success'])): ?> 
                <!-- tampilin pesan sukses -->
                <div class="alert alert-success text-center"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <!--
                action="prosesLoginMember.php" → data form dikirim ke file ini untuk diproses
                method="POST" → data dikirim via HTTP POST (tidak terlihat di URL, lebih aman)
            -->
            <form action="prosesLoginMember.php" method="POST">
                <!-- input username -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <!-- ikon orang di sisi kiri input -->
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <!-- input username -->
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <!-- input password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <!-- ikon gembok di sisi kiri input -->
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <!-- input password, kl diketik otomatis disembunyikan -->
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <!-- tombol submit login -->
                 <!-- buat tombol full-width -->
                <div class="d-grid mt-4">
                    <button type="submit" class="btn-login">Login <i class="bi bi-arrow-right-circle ms-2"></i></button>
                </div>
                <!-- link ke halaman register klo belum punya akun -->
                <div class="text-center mt-3">
                    <small>Don't have an account? <a href="halaman_regis.php" class="text-warning">Register here</a></small>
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