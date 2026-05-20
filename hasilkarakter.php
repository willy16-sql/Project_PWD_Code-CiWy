<?php
session_start();

//ambil karakter dari query parameter, jika tidak ada default ke 'Elara'
$karakter = isset($_GET['karakter']) ? htmlspecialchars($_GET['karakter']) : 'Elara';
// simpan karakter yg dipilih dalam sesi, sehingga halaman lain bisa membaca karakter yg dipilih
$_SESSION['selected_character'] = $karakter;

//mapping nama karakter ke file gambar (sama seperti di halaman2.php)
$avatar_map = [
    'Elara' => 'profil1.png',
    'Lylia' => 'profil2.png',
    'Aurel' => 'profil3.png',
    'Violet' => 'profil4.png',
    'Crystal' => 'profil5.png',
    'Mora' => 'profil6.png',
    'Orchid' => 'profil7.png'
];

$avatar = isset($avatar_map[$karakter]) ? $avatar_map[$karakter] : 'profil1.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Confirm Character | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: -1;
        }
        .confirmation-card {
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            padding: 2rem;
            text-align: center;
            max-width: 450px;
            width: 90%;
            border: 1px solid rgba(255,215,0,0.4);
            box-shadow: 0 20px 30px rgba(0,0,0,0.4);
            animation: bounceIn 0.5s;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.95); }
            100% { transform: scale(1); opacity: 1; }
        }
        .character-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #facc15;
            margin-bottom: 1rem;
            background: #1e293b;
        }
        .confirmation-card i {
            font-size: 2rem;
            color: #facc15;
            margin-bottom: 0.5rem;
        }
        .confirmation-card h2 {
            color: #facc15;
            margin-bottom: 0.5rem;
            font-size: 1.6rem;
        }
        .character-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            background: rgba(0,0,0,0.5);
            display: inline-block;
            padding: 0.2rem 1.2rem;
            border-radius: 40px;
            margin: 0.3rem 0;
        }
        .confirmation-card p {
            color: white;
            margin: 0.3rem 0;
            font-size: 0.9rem;
        }
        .btn-dashboard {
            background: #facc15;
            color: #0f172a;
            font-weight: bold;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
            margin-top: 0.8rem;
            transition: 0.2s;
            font-size: 0.8rem;
        }
        .btn-dashboard i {
            font-size: 0.75rem;
            margin-right: 4px;
        }
        .btn-dashboard:hover {
            background: #eab308;
            transform: scale(1.02);
        }
    </style>
</head>
<body>
<!-- kartu konfirmasi karakter -->
<div class="confirmation-card">
    <!-- avatar yg dipilih, diambil dr $avatar hasil mapping -->
    <img src="<?= $avatar ?>" alt="<?= $karakter ?>" class="character-avatar">
    <h2>🎉 Congrats! 🎉</h2>
    <!-- tampilkan nama karakter yang dipilih -->
    <p>Character:</p>
    <div class="character-name"><?= $karakter ?></div>
    <p>has been successfully selected!</p>

    <!-- tombol untuk melanjutkan ke dashboard -->
    <a href="dashboard.php" class="btn-dashboard"><i class="fas fa-gamepad"></i> Start Learning</a>
</div>
</body>
</html>
