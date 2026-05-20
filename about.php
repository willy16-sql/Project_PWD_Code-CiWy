<?php
session_start();
//kalo belum login, diarahkan ke login(redirect)
if (!isset($_SESSION['member_login'])) {
    header("Location: halaman_login.php");
    exit; 
    //selesai redirect lgsg keluar
}

include 'koneksi.php';
include 'streak_functions.php';
//manggil fungsi untuk update streak harian user yang tersimpan di sesi
updateUserStreak($_SESSION['user_id'], $koneksi);


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Code CiWy | About Us</title>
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
        /* pseudo element utk overlay gelap di atas bg agar teks kebaca */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7); 
            /*overlay hitam transparan buat bg*/
            z-index: -1; 
            /*ditaro di belakang konten*/
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, #ffa629, #ffa200, #ff9a42, #ff6a00);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); 
            /*bayangan di bawah navbar*/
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

        .nav-link.active {
            color: #facc15 !important;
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

        /* About Us */
        .about-container {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 2rem;
            flex: 1;
        }

        /* judul utama halaman About Us */
        .about-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #facc15;
            text-align: center;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .about-text {
            color: #e2e8f0;
            line-height: 1.8;
            font-size: 1.05rem;
            margin-bottom: 5rem;
            text-align: justify; 
            /*rata kanan kiri*/
        }

        .about-text p {
            margin-bottom: 1.2rem;
        }

        .highlight {
            color: #facc15;
            font-weight: bold;
        }

        .about-photo {
            width: 100%;
            margin: 2rem 0 0.5rem 0;
        }
        
        .about-photo img {
            width: 100%;
            display: block;
            border-radius: 0;
        }

        .photo-caption {
            text-align: center;
            color: #facc15;
            margin-top: 0.3rem;
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* bagian Misi */
        .mission-section {
            margin: 2rem 0;
        }

        .mission-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #facc15;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .mission-text {
            color: #e2e8f0;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        .mission-quote {
            color: #facc15;
            font-style: italic;
            border-left: 4px solid #facc15;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        .features-list {
            list-style: none;
            margin-top: 1rem;
            margin-left: 0;
            padding-left: 0;
        }

        .features-list li {
            margin: 0.8rem 0;
            padding-left: 1.5rem;
            position: relative;
            color: #e2e8f0;
        }

        .features-list li::before {
            content: "►";
            color: #facc15;
            position: absolute; 
            /*ikon panah diposisikan relative ke elemen list <li>*/
            left: 0; 
            /*ditempel di sini*/
        }

        /* layout 2 kolom (bahasa & kontak) */
        /* pake flexbox biar 2 kolom sejajar horizontal */
        .bottom-row {
            display: flex;
            gap: 4rem;
            margin: 2rem 0;
            flex-wrap: wrap; 
            /* kolom bakal turun ke bawah kl layarnya ga cukup*/
            justify-content: space-between;
        }
        /* kolom kiri: daftar bahasa pemrograman */
        .languages-col {
            flex: 1;
            min-width: 250px;
            max-width: 45%;
        }
        /* kolom kanan: informasi kontak */
        .contact-col {
            flex: 1;
            min-width: 250px;
            max-width: 45%;
            text-align: right;
        }
        /* subjudul masing masing kolom */
        .section-subtitle {
            font-size: 1.5rem;
            font-weight: bold;
            color: #facc15;
            margin-bottom: 1.2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .contact-info p {
            margin: 0.8rem 0;
            color: #e2e8f0;
        }

        .contact-info a {
            color: #facc15;
            text-decoration: none;
        }

        .contact-info a:hover {
            text-decoration: underline;
        }

        /* ngatur ikon bahasa pemrogramman */
        .lang-icons {
            display: flex;
            flex-wrap: wrap;
            gap: 1.2rem;
            align-items: center;
        }

        .lang-item {
            background: rgba(255, 215, 0, 0.15);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            border: 1px solid #facc15;
            font-size: 1rem;
            color: #e2e8f0;
        }

        /* efek gradient di footer */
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

        /* responsif untuk layar kecil */
        @media (max-width: 768px) {
            .about-title {
                font-size: 1.8rem;
            }

            .about-text {
                font-size: 0.95rem;
            }

            .mission-title {
                font-size: 1.4rem;
            }

            .mission-text {
                font-size: 0.95rem;
            }

            .section-subtitle {
                font-size: 1.2rem;
            }

            .about-container {
                padding: 0 1rem;
            }

            .bottom-row {
                flex-direction: column;
                gap: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Code CiWy <span>| Learn Coding</span></a>
            <!-- Toggler button buat buka tutup menu -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
                    <!-- dropdown menu buat user -->
                    <li class="nav-item dropdown">
                        <!-- waktu diklik, buka dropdown (data-bs-toggle="dropdown") -->
                         <!-- toggle = mengubah tampilan -->
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-warning">✨ Happy Learning!</span></li>
                            <li>
                                <hr class="dropdown-divider">
                                <!-- (divider) garis pemisah di dropdown -->
                            </li>
                            <li><a class="dropdown-item" href="halaman_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten About Us -->
    <div class="about-container">
        <h1 class="about-title">About Us</h1>

        <div class="about-text">
            We are <span class="highlight">Cilla and William</span>, two second-semester students from the Informatics Department, UPN "Veteran" Yogyakarta (UPNVY). As part of our Web Programming Practical Course, we created <span class="highlight">Code CiWy</span> — an e-learning platform for those who want to learn coding in a fun, interactive, and pixel-style design.</p>
            CiWy comes from Cilla and Willy (William). We combined our names because this project is the result of teamwork, late nights with XAMPP, debugging sessions, and lots of coffee. We hope Code CiWy can grow into a platform that helps more students — especially beginners. </p>
        </div>

        <!-- Foto full lebar -->
        <div class="about-photo">
            <div class="photo-caption">✨ Code CiWy Team ✨</div>
            <img src="fotbar.png" alt="Cilla and William" onerror="this.src='profil1.png'"> 
            <!-- (onerror) buat kl gambar fotbar gagal, diganti dengan gambar cadangan dr src  -->
        </div>

        <!-- 2 kolom (bahasa & kontak) -->
        <div class="bottom-row">
            <!-- kiri(col): bahasa -->
            <div class="languages-col">
                <h3 class="section-subtitle">🌀 Languages</h3>
                <div class="lang-icons">
                    <span class="lang-item">🌐 HTML</span>
                    <span class="lang-item">🎨 CSS</span>
                    <span class="lang-item">⚡ JavaScript</span>
                    <span class="lang-item">🐘 PHP</span>
                    <span class="lang-item">📱 MySQL</span>
                    <span class="lang-item">🐍 Python</span>
                    <span class="lang-item">💻 C++</span>
                </div>
            </div>

            <!-- kanan(col): contact -->
            <div class="contact-col">
                <h3 class="section-subtitle">📬 Contact Us</h3>
                <div class="contact-info">
                    <!-- mailto utk buka link khusus email secara otomatis waktu diklik -->
                    <p><strong>Cilla</strong> – <a href="mailto:christania.priscilla30@gmail.com">christania.priscilla30@gmail.com</a></p>
                    <p><strong>William</strong> – <a href="mailto:williamhulu16@gmail.com">williamhulu16@gmail.com</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 <span>Code CiWy</span> | Learn to Code — Easier, Faster, More Fun </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>