<?php
session_start();
// Jika belum login, arahkan ke login
if (!isset($_SESSION['member_login'])) {
    header("Location: halaman_login.php");
    exit;
}

include 'koneksi.php';
include 'streak_functions.php';
updateUserStreak($_SESSION['user_id'], $koneksi);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Code CiWy | Learn Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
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

        /* Navbar konsisten dengan gradien */
        .navbar-custom {
            background: linear-gradient(90deg, #ffa629, #ffa200, #ff9a42, #ff6a00);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand span {
            color: #facc15;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #facc15 !important;
            transform: translateY(-2px);
        }

        .dropdown-menu {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid #facc15;
        }

        .dropdown-item {
            color: white;
        }

        .dropdown-item:hover {
            background: #facc15;
            color: #0f172a;
        }

        .splash-card {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            padding: 2.5rem 2rem;
            text-align: center;
            max-width: 500px;
            margin: 2rem auto;
            border: 1px solid rgba(255, 215, 0, 0.4);
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-icon {
            font-size: 4rem;
            color: #facc15;
            margin-bottom: 1rem;
        }

        .splash-card h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .splash-card p {
            color: #e2e8f0;
            margin-bottom: 1.8rem;
        }

        .btn-start {
            background: #facc15;
            color: #0f172a;
            font-weight: bold;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }

        .btn-start:hover {
            background: #eab308;
            transform: scale(1.05);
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

        .welcome-text {
            color: #facc15;
            font-weight: 500;
            margin-right: 1rem;
        }
    </style>
</head>

<body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <!-- logo yg konek ke link index -->
            <a class="navbar-brand fw-bold" href="index.php">Code CiWy <span>| Learn Coding</span></a>
            <!-- tombol hamburger buat layar kecil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- menu navigasi(home, dashboard, about us, dan dropdown) -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>

                    <!-- dropdown menu akun user yg sedang login -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i>
                            <!-- menampilkan username dari sesi, htmlspecialcharacters mencegah XSS -->
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-warning">✨ Happy learning!</span></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!-- tombol logout untuik akhiri sesi -->
                            <li><a class="dropdown-item" href="halaman_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- splash card -->
    <div class="container">
        <div class="splash-card">
            <!-- ikon laptop sebagai visual logo -->
            <div class="logo-icon"><i class="fas fa-laptop-code"></i></div>
            <h1>Code CiWy</h1>
            <p> Learn to Code — Easier, Faster, More Fun </p>
            <!-- tombol start adventure, diarahkan ke halaman2.php -->
            <a href="halaman2.php" class="btn-start">Start Adventure <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <!-- footer -->
    <footer class="footer">
        <p>© 2025 <span>Code CiWy</span> | Learn to Code — Easier, Faster, More Fun </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
