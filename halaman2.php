<?php
session_start();
if (!isset($_SESSION['member_login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
include 'streak_functions.php';
updateUserStreak($_SESSION['user_id'], $koneksi);

//data karakter
$characters = [
    1 => ["name" => "Elara", "avatar" => "profil1.png"],
    2 => ["name" => "Lylia", "avatar" => "profil2.png"],
    3 => ["name" => "Aurel", "avatar" => "profil3.png"],
    4 => ["name" => "Violet", "avatar" => "profil4.png"],
    5 => ["name" => "Crystal", "avatar" => "profil5.png"],
    6 => ["name" => "Mora", "avatar" => "profil6.png"],
    7 => ["name" => "Orchid", "avatar" => "profil7.png"]
];

// Ambil index karakter dari GET (default: 1)
$currentIndex = isset($_GET['index']) ? (int)$_GET['index'] : 1;
if ($currentIndex < 1) $currentIndex = 1;
if ($currentIndex > 7) $currentIndex = 7;

$currentChar = $characters[$currentIndex];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Choose Character | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            background-position: center center;
            font-family: 'Segoe UI', system-ui, 'Roboto', sans-serif;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }
        .container-custom {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        .title {
            text-align: center;
            font-weight: 800;
            font-size: 2.2rem;
            color: #ffffff;
            text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.8);
            margin-bottom: 0.5rem;
        }
        .subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #facc15;
            background: rgba(0,0,0,0.5);
            display: inline-block;
            padding: 0.5rem 1.8rem;
            border-radius: 40px;
            backdrop-filter: blur(5px);
            margin-bottom: 2rem;
        }
        .main-character {
            text-align: center;
            margin-bottom: 2rem;
        }
        .main-avatar {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #facc15;
            box-shadow: 0 20px 30px rgba(0,0,0,0.5);
            background: #1e293b;
        }
        .main-name {
            margin-top: 1rem;
            font-size: 1.8rem;
            font-weight: bold;
            color: #facc15;
            text-shadow: 1px 1px 3px black;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .nav-btn {
            background: rgba(0,0,0,0.6);
            border: none;
            color: #facc15;
            font-size: 1.5rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            backdrop-filter: blur(4px);
            transition: 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .nav-btn:hover {
            background: #facc15;
            color: #0f172a;
            transform: scale(1.05);
        }
        .thumbnail-strip {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            border-radius: 60px;
            padding: 0.8rem 1rem;
            margin: 1rem 0;
        }
        .thumbnail-container {
            display: flex;
            overflow-x: auto;
            gap: 1.2rem;
            padding: 0.5rem 0.2rem;
            scroll-behavior: smooth;
            scrollbar-width: thin;
        }
        .thumbnail-container::-webkit-scrollbar {
            height: 4px;
        }
        .thumbnail-container::-webkit-scrollbar-track {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .thumbnail-container::-webkit-scrollbar-thumb {
            background: #facc15;
            border-radius: 10px;
        }
        .thumbnail {
            flex: 0 0 auto;
            text-align: center;
            width: 85px;
            transition: transform 0.2s;
        }
        .thumbnail a {
            text-decoration: none;
        }
        .thumbnail img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #cbd5e1;
            transition: 0.2s;
        }
        .thumbnail.active img {
            border: 3px solid #facc15;
            box-shadow: 0 0 0 2px rgba(250,204,21,0.5);
            transform: scale(1.05);
        }
        .thumbnail span {
            display: block;
            font-size: 0.65rem;
            color: white;
            margin-top: 0.3rem;
        }
        .next-button {
            text-align: center;
            margin-top: 2rem;
        }
        .btn-dashboard {
            background: #facc15;
            color: #0f172a;
            font-weight: bold;
            padding: 0.7rem 2rem;
            border-radius: 40px;
            text-decoration: none;
            transition: 0.2s;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-dashboard:hover {
            background: #eab308;
            transform: scale(1.03);
        }
        .streak-badge {
            background: #facc15;
            color: #0f172a;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-top: -10px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .main-avatar { width: 180px; height: 180px; }
            .main-name { font-size: 1.4rem; }
            .thumbnail { width: 70px; }
            .thumbnail img { width: 55px; height: 55px; }
        }
    </style>
</head>
<body>

<div class="container-custom">
    <div class="header-area">
    <!-- header: judul+badge streak sejejar pake flexbox bootsrap -->
    <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
        <div class="title">Welcome to Code CiWy</div>
        <!-- tampilin streak hari dari sesi -->
        <div class="streak-badge" style="margin:0;">
            🔥 Streak <?= $_SESSION['streak'] ?? 0 ?> Day
        </div>
    </div>
    <!-- subtitle pilih karakter -->
    <div class="d-flex justify-content-center">
        <div class="subtitle"><i class="fas fa-user-astronaut me-2"></i> Please choose your character</div>
    </div>

    <!-- avatar karakter -->
    <!-- nampilin foto & nama karakter yang dipilih -->
    <div class="main-character">
        <img class="main-avatar" src="<?= $currentChar['avatar'] ?>" alt="<?= $currentChar['name'] ?>">
        <div class="main-name"><?= $currentChar['name'] ?></div>
    </div>

    <!-- tombol navigasi -->
    <div class="nav-buttons">
        <!-- link mengurangi index sebesar 1 → pindah ke karakter sebelumnya -->
        <?php if ($currentIndex > 1): ?>
            <a href="?index=<?= $currentIndex - 1 ?>" class="nav-btn"><i class="fas fa-chevron-left"></i></a>
        <?php else: ?>
            <!-- tombol nonaktif untuk karakter pertama -->
            <span class="nav-btn" style="opacity:0.5; cursor:not-allowed;"><i class="fas fa-chevron-left"></i></span>
        <?php endif; ?>
        
        <?php if ($currentIndex < 7): ?>
            <!-- link menambah index sebesar 1 → pindah ke karakter berikutnya -->
            <a href="?index=<?= $currentIndex + 1 ?>" class="nav-btn"><i class="fas fa-chevron-right"></i></a>
        <?php else: ?>
            <!-- tombol nonaktif untuk karakter terakhir -->
            <span class="nav-btn" style="opacity:0.5; cursor:not-allowed;"><i class="fas fa-chevron-right"></i></span>
        <?php endif; ?>
    </div>

    <!-- thumbnail strip smua karakter -->
    <div class="thumbnail-strip">
        <div class="thumbnail-container">

            <!-- tiap karakter ditampilkan sebagai thumbnail kecil -->
            <?php foreach ($characters as $idx => $char): ?>
                <div class="thumbnail <?= ($idx == $currentIndex) ? 'active' : '' ?>">
                    <!-- link untuk memilih karakter -->
                    <a href="?index=<?= $idx ?>">
                        <img src="<?= $char['avatar'] ?>" alt="<?= $char['name'] ?>">
                        <span><?= $char['name'] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- tombol lanjut ke dashboard -->
     <!-- urlencode() dipake agar nama karakter yang mengandung spasi atau karakter khusus tidak menyebabkan error -->
    <div class="next-button">
        <a href="hasilkarakter.php?karakter=<?= urlencode($currentChar['name']) ?>" class="btn-dashboard">
            <i class="fas fa-gamepad me-2"></i> Continue to Dashboard
        </a>
    </div>
</div>

</body>
</html>
