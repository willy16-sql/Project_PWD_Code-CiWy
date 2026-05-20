<?php
session_start();
//kalo belum login, diarahkan ke login(redirect)
if (!isset($_SESSION['member_login'])) {
    header("Location: login.php");
    exit;
}


include 'koneksi.php';
include 'streak_functions.php';
//manggil fungsi untuk update streak harian user yang tersimpan di sesi
updateUserStreak($_SESSION['user_id'], $koneksi);

//manggil karakter yang dipilih user dari sesi, default 'Elara' kl belum dipilih
$selectedChar = $_SESSION['selected_character'] ?? 'Elara';
//mapping karakter ke nama avatar, default ke profil1.png Elara
$avatar_map = [
    'Elara' => 'profil1.png',
    'Liana' => 'profil2.png',
    'Aurelia' => 'profil3.png',
    'Crystal' => 'profil4.png',
    'Violet' => 'profil5.png',
    'Mira' => 'profil6.png',
    'Orchid' => 'profil7.png',
    'Lylia' => 'profil2.png',
    'Aurel' => 'profil3.png',
    'Mora' => 'profil6.png'
];

//nentuin file avatar yg dipake
$avatar = $avatar_map[$selectedChar] ?? 'profil1.png';
//ambil parameter dari url (?game=dadu / ?game=tictactoe), default string kosong
$game_selected = isset($_GET['game']) ? $_GET['game'] : '';

//game dadu
$game_dadu_result = null; //hasil lemparan dadu
$game_dadu_message = ''; //pesan hasil lemparan dadu
$game_tebak_message = ''; //pesan hasil tebakan (benar/salah)
$tebakan = null; //angka tebakan user

//kl tombol "lempar" ditekan (tanpa tebakan)
if (isset($_POST['game_dadu_roll'])) {
    $game_dadu_result = rand(1, 6); //generate angka random 1-6
    $game_dadu_message = "Anda mendapatkan angka <strong>$game_dadu_result</strong>";
}

//kl tombol "tebak" ditekan (tebak+lempar sekaligus)
if (isset($_POST['game_dadu_guess'])) {
    $tebakan = (int)$_POST['guess']; //ambil input tebakan & konversi ke int
    if ($tebakan >= 1 && $tebakan <= 6) {
        $game_dadu_result = rand(1, 6);
        $game_dadu_message = "Dadu keluar: <strong>$game_dadu_result</strong>";
        //bandingkan tebakan dengan hasil dadu
        $game_tebak_message = $tebakan == $game_dadu_result ? "🎉 Tebakan Kamu benar!" : "😔 Tebakan Kamu salah.";
    } else {
        $game_dadu_message = "Masukkan angka 1 sampai 6.";
    }
}

//game tictactoe
//kalo blm ada sesi board, buat board kosong 3x3, set giliran awal ke 'X', dan blm ada pemenang
if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 3, array_fill(0, 3, ''));
    $_SESSION['turn'] = 'X'; //giliran 1 selalu x
    $_SESSION['winner'] = ''; //blm ada pemenang
}

//referensi ke variabel sesi (make dan agar perubahan langsung tersimpan ke sesi)
$board = &$_SESSION['board'];
$turn = &$_SESSION['turn'];
$winner = &$_SESSION['winner'];

//reset papan kl ada parameter ?reset=1 di URL
if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    $_SESSION['board'] = array_fill(0, 3, array_fill(0, 3, ''));
    $_SESSION['turn'] = 'X';
    $_SESSION['winner'] = '';
}

//proses klik sel papan tictactoe (pake GET: ?row=x&col=y)
if ($winner === '' && isset($_GET['row']) && isset($_GET['col']) && $game_selected == 'tictactoe') {
    $row = (int)$_GET['row'];
    $col = (int)$_GET['col'];

    //validasi: baris/kolom dalam range dan sel blm terisi
    if ($row >= 0 && $row < 3 && $col >= 0 && $col < 3 && $board[$row][$col] === '') {
        $board[$row][$col] = $turn;
        //cek kemenangan(baris, kolom, diagonal)
        $win = false;
        for ($i = 0; $i < 3; $i++) {
            //cek baris ke-i: semua nilainya sama dan tidak kosong
            if ($board[$i][0] !== '' && $board[$i][0] === $board[$i][1] && $board[$i][1] === $board[$i][2]) $win = true;
            //cek kolom ke-i: semua nilainya sama dan tidak kosong
            if ($board[0][$i] !== '' && $board[0][$i] === $board[1][$i] && $board[1][$i] === $board[2][$i]) $win = true;
        }
        //cek diagonal kiri,atas ke kanan,bawah
        if ($board[0][0] !== '' && $board[0][0] === $board[1][1] && $board[1][1] === $board[2][2]) $win = true;
        //cek diagonal kanan,atas ke kiri,bawah
        if ($board[0][2] !== '' && $board[0][2] === $board[1][1] && $board[1][1] === $board[2][0]) $win = true;
        
        if ($win) {
            $winner = $turn; //simpen pemenang
        } elseif (empty(array_filter(array_merge(...$board)))) {
            $winner = 'Draw'; //kl seri ga ad yg menang
        } else {
            $turn = $turn === 'X' ? 'O' : 'X'; //ganti giliran x-o, o-x
        }
    }
}
//fungsi buat ngubah angka dadu(1-6) jd simbol unicode dadu
function daduSymbol($num)
{
    // indeks 0 kosong, 1-6 sesuai simbol dadu unicode
    $symbols = ['', '⚀', '⚁', '⚂', '⚃', '⚄', '⚅'];
    return $symbols[$num] ?? '';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Code CiWy</title>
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
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.65);
            z-index: -1;
        }

        .header-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 2rem;
            margin-bottom: 0.5rem;
            flex-wrap: wrap;
        }

        .character-avatar-small {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #facc15;
        }

        .dashboard-title {
            font-weight: 800;
            font-size: 2.2rem;
            color: #ffffff;
            text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.8);
        }

        .streak-badge {
            background: #facc15;
            color: #0f172a;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-weight: bold;
        }

        .description {
            text-align: center;
            max-width: 450px;
            margin: 0 auto 1.5rem auto;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(6px);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            color: #facc15;
            font-size: 1rem;
            font-weight: 600;
        }

        .card-scroll-wrapper {
            position: relative;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 2.5rem;
        }

        .card-container {
            display: flex;
            overflow-x: auto;
            gap: 1.8rem;
            padding: 1rem 0.5rem 2rem 0.5rem;
            scrollbar-width: thin;
            cursor: grab;
        }

        .card-link {
            text-decoration: none !important;
            color: inherit !important;
        }

        .card-link:hover {
            color: inherit !important;
        }

        .card {
            width: 280px;
            border-radius: 1.3rem;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
            overflow: hidden;
            transition: transform 0.25s ease;
            color: white;
        }

        .card:hover {
            transform: scale(1.07);
        }

        .card-img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .card-body {
            text-align: center;
            padding: 1rem 0.8rem;
            background: rgba(0, 0, 0, 0.7);
        }

        .card-title {
            font-weight: 800;
            font-size: 1.2rem;
            color: #facc15;
            margin-bottom: 0.3rem;
        }

        .card-text {
            font-size: 0.85rem;
            color: #e2e8f0;
        }

        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            cursor: pointer;
        }

        .btn-left {
            left: 0;
        }

        .btn-right {
            right: 0;
        }

        .info-geser {
            text-align: center;
            margin: 1rem 0 2rem;
            color: #f1f5f9;
            background: rgba(0, 0, 0, 0.5);
            display: inline-block;
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
            font-size: 0.9rem;
        }

        .about-left {
            margin: 2rem 2.5rem 4rem 2.5rem;
            text-align: left;
            color: #ffffff;
            line-height: 1.6;
        }

        .about-left h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #facc15;
        }

        .footer {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.2) 15%, rgba(0, 0, 0, 0.6) 40%, rgba(0, 0, 0, 0.85) 70%, rgba(0, 0, 0, 0.95) 100%);
            padding: 2rem 1rem 0.8rem;
        }

        .footer-grid {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 1rem;
        }

        .footer-col {
            flex: 1;
            min-width: 120px;
        }

        .footer-col h5 {
            color: #facc15;
            font-size: 0.7rem;
            border-left: 2px solid #facc15;
            padding-left: 6px;
        }

        .footer-col a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.65rem;
        }

        .footer-col a:hover {
            color: #facc15;
        }

        .footer-copyright {
            text-align: center;
            padding-top: 0.8rem;
            font-size: 0.55rem;
            color: #cbd5e1;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-header {
            position: absolute;
            top: 10px;
            right: 15px;
        }

        .btn-logout {
            background: rgba(255, 13, 0, 0.1);
            border: 1px solid #facc15;
            color: #facc15;
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #facc15;
            color: #0f172a;
        }

        .game-section {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 1.5rem;
            padding: 1.5rem;
            margin: 1rem 2.5rem;
        }

        .game-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #facc15;
            text-align: center;
            margin-bottom: 1rem;
        }

        .game-options {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .game-card {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            width: 220px;
            border: 1px solid rgba(250, 204, 21, 0.3);
            transition: 0.2s;
            text-decoration: none !important;
            color: white !important;
            display: block;
        }

        .game-card:hover {
            transform: translateY(-5px);
            border-color: #facc15;
            color: #facc15 !important;
        }

        .game-icon {
            font-size: 3rem;
            color: #facc15;
        }

        .game-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #facc15;
        }

        .game-desc {
            font-size: 0.8rem;
            color: #cbd5e1;
        }

        .game-play-area {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 1rem;
            padding: 1rem;
        }

        .back-btn {
            background: #334155;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            display: inline-block;
            margin-bottom: 1rem;
            font-size: 0.8rem;
            text-decoration: none !important;
        }

        .back-btn:hover {
            background: #facc15;
            color: black;
        }

        .dadu-display {
            font-size: 5rem;
            text-align: center;
            color: #facc15;
        }

        .game-btn {
            background: #facc15;
            color: #0f172a;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
        }

        .game-btn:hover {
            background: #eab308;
        }

        .tictactoe-board {
            display: grid;
            grid-template-columns: repeat(3, 80px);
            gap: 5px;
            justify-content: center;
            margin: 1rem 0;
        }

        .tictactoe-cell {
            background: #334155;
            border-radius: 10px;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .tictactoe-cell:hover {
            background: #22c55e;
        }

        .tictactoe-cell.X {
            color: #facc15;
        }

        .tictactoe-cell.O {
            color: #22c55e;
        }

        /* Perbaikan warna teks game */
        .game-play-area h4 {
            color: #facc15 !important;
            text-align: center;
            margin-bottom: 1rem;
        }

        .game-play-area p {
            color: #e2e8f0 !important;
        }

        .game-play-area strong {
            color: #facc15 !important;
        }

        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 1.4rem;
            }

            .game-card {
                width: 180px;
            }

            .game-section {
                margin: 1rem;
            }

            .about-left {
                margin: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid py-3">
        <!-- tombol logout di kanan atas -->
        <div class="logout-header">
            <a href="halaman_logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <!-- header: karakter + judul + badge streak -->
        <div class="header-area">
            <img src="<?= $avatar ?>" class="character-avatar-small" alt="<?= htmlspecialchars($selectedChar) ?>">
            <div class="dashboard-title">Welcome to Code CiWy</div>
            <!-- nampilin jumlah streak hari dari sesi; default 0 jika belum ada -->
            <div class="streak-badge">🔥 Streak <?= $_SESSION['streak'] ?? 0 ?> Day</div>
        </div>

        <div class="description"><i class="fas fa-rocket"></i> Learn to Code — Easier, Faster, More Fun</div>
        <!-- card materi (horizontal scroll) -->
        <div class="card-scroll-wrapper">
            <button class="scroll-btn btn-left" id="scrollLeftBtn"><i class="fas fa-chevron-left"></i></button>
            <div class="card-container" id="cardContainer">
                <?php
                $cards = [
                    0 => ["name" => "🌐 HTML", "gif" => "cover1.gif", "desc" => "Dasar kerangka web modern"],
                    1 => ["name" => "🎨 CSS", "gif" => "cover2.gif", "desc" => "Styling & layout responsif"],
                    2 => ["name" => "⚡ JavaScript", "gif" => "cover3.gif", "desc" => "Interaktif & DOM manipulation"],
                    3 => ["name" => "🐘 PHP", "gif" => "cover4.gif", "desc" => "Backend & database terintegrasi"],
                    4 => ["name" => "📱 MySQL", "gif" => "cover5.gif", "desc" => "Database untuk aplikasi web"],
                    5 => ["name" => "🐍 Python", "gif" => "cover6.gif", "desc" => "Komponen & SPA"],
                    6 => ["name" => "💻 C++", "gif" => "cover7.gif", "desc" => "Utility-first styling"]
                ];
                // loop buat nampilin card dari array $cards, link ke materi.php dengan parameter id sesuai key array
                foreach ($cards as $id => $card): ?>
                    <!-- link ke halaman materi dengan id sebagai parameter URL -->
                    <a href="materi.php?id=<?= $id ?>" class="card-link">
                        <div class="card">
                            <img src="<?= htmlspecialchars($card['gif']) ?>" class="card-img">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($card['name']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($card['desc']) ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <!-- tombol scroll ke kanan kanan -->
            <button class="scroll-btn btn-right" id="scrollRightBtn"><i class="fas fa-chevron-right"></i></button>
        </div>
        
        <div class="d-flex justify-content-center mt-2">
            <div class="info-geser"><i class="fas fa-hand-peace me-2"></i> Swipe left/right — tap card to zoom!</div>
        </div>

        <!-- Game Section -->
        <div class="game-section">
            <div class="game-title"><i class="fas fa-gamepad me-2"></i> Play & Learn</div>

            <?php if ($game_selected == ''): ?>
                <!-- tampilan awal pilihan 2 game -->
                <div class="game-options">
                    <a href="?game=dadu" class="game-card">
                        <div class="game-icon">🎲</div>
                        <div class="game-name">Dadu Acak</div>
                        <div class="game-desc">Lempar dadu & tebak angka</div>
                    </a>
                    <a href="?game=tictactoe" class="game-card">
                        <div class="game-icon">❌⭕</div>
                        <div class="game-name">Tic-Tac-Toe</div>
                        <div class="game-desc">Main XOX lawan teman</div>
                    </a>
                </div>
            <!-- pilih game dadu -->
            <?php elseif ($game_selected == 'dadu'): ?>
                <div class="game-play-area">
                    <a href="?" class="back-btn"><i class="fas fa-arrow-left me-1"></i>Back to Game Selection</a>
                    <h4>🎲 Dadu Acak</h4>
                    <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin: 20px 0;">
                        <!-- form lempar dadu tanpa nebak -->
                        <form method="POST">
                            <button type="submit" name="game_dadu_roll" class="game-btn" style="padding: 10px 20px;">🎲 Lempar Dadu</button>
                        </form>
                        <!-- form lempar + nebak dadu sekaligus -->
                        <form method="POST" style="display: flex; gap: 10px;">
                            <input type="number" name="guess" min="1" max="6" placeholder="Tebak 1-6"
                                style="background:#0f172a; color:white; border:1px solid #facc15; border-radius:20px; padding:8px 12px; width:120px; text-align:center;">
                            <button type="submit" name="game_dadu_guess" class="game-btn">🤔 Tebak</button>
                        </form>
                    </div>
                    <?php if ($game_dadu_result): ?>
                        <div style="text-align: center;">
                            <!-- tampilin simbol dadu hasil lemparan -->
                            <div class="dadu-display" style="background: #0f172a; display: inline-block; padding: 20px 40px; border-radius: 20px;">
                                <?= daduSymbol($game_dadu_result) ?>
                            </div>
                            <p style="color: #e2e8f0; margin-top: 10px;"><?= $game_dadu_message ?></p>
                            <?php if ($game_tebak_message): ?>
                                <!-- warna teks: hijau kl benar, merah kl salah -->
                                <p class="<?= strpos($game_tebak_message, 'benar') !== false ? 'text-success' : 'text-danger' ?>"><?= $game_tebak_message ?></p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 30px;">
                            <p style="color: #94a3b8;">Klik "Lempar Dadu" untuk mulai bermain, atau "Tebak" untuk menebak angka!</p>
                        </div>
                    <?php endif; ?>
                </div>
            <!-- pilih game tic-tac-toe -->
            <?php elseif ($game_selected == 'tictactoe'): ?>
                <div class="game-play-area">
                    <a href="?" class="back-btn"><i class="fas fa-arrow-left me-1"></i> Kembali ke Pilihan Game</a>
                    <h4>❌⭕ Tic-Tac-Toe</h4>
                    <div class="tictactoe-board">
                        <?php for ($r = 0; $r < 3; $r++): ?>
                            <?php for ($c = 0; $c < 3; $c++): ?>
                                <?php $cell = $board[$r][$c]; ?>
                                <?php if ($cell === '' && $winner === ''): ?>
                                    <!-- sel kosong, bisa diklik, trs kirim koordinat via url -->
                                    <a href="?game=tictactoe&row=<?= $r ?>&col=<?= $c ?>" class="tictactoe-cell"></a>
                                <?php else: ?>
                                    <!-- sel terisi atau game selesai: tampilkan simbol, gabisa diklik -->
                                    <span class="tictactoe-cell <?= $cell ?>"><?= $cell ?></span>
                                <?php endif; ?>
                            <?php endfor; ?>
                        <?php endfor; ?>
                    </div>

                    <!-- status game: menang/seri/giliran -->
                    <div class="text-center" style="margin-top: 10px;">
                        <?php if ($winner): ?>
                            <?php if ($winner === 'Draw'): ?>
                                <p style="color: #e2e8f0;">🤝 Hasilnya Seri!</p>
                            <?php else: ?>
                                <p style="color: #e2e8f0;">🎉 Pemain <strong style="color:#facc15;"><?= $winner ?></strong> Menang!</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p style="color: #e2e8f0;">Giliran: <strong style="color:#facc15;"><?= $turn ?></strong></p>
                        <?php endif; ?>
                    </div>
                    <!-- tombol reset game -->
                    <div class="text-center" style="margin-top: 10px;">
                        <a href="?game=tictactoe&reset=1" class="game-btn">Reset Game</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!-- teks deskripsi singkat platform -->
        <div class="about-left">
            <h2><i class="fas fa-hand-sparkles"></i> Hello, We're Code CiWy</h2>
            <p><i class="fas fa-graduation-cap"></i> We know coding can feel intimidating at first — trust us, we've been there. That's exactly why Code CiWy exists. We built this place for people like you — curious, motivated, and ready to learn, but maybe just a little unsure where to start. With bite-sized lessons designed to grow with you, a live code editor so you can practice as you learn, a game zone that makes it actually fun, quizzes, practice challenges, and a streak system that celebrates every single day you show up — Code CiWy is the learning buddy you never knew you needed. You don't have to be a genius to get started. You just have to <strong>start</strong>.</p>
        </div>

        <div class="footer">
            <div class="footer-grid">
                <div class="footer-col">
                    <h5>RESOURCES</h5>
                    <ul>
                        <li><a href="#">Application</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Systems</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>PRICING</h5>
                    <ul>
                        <li><a href="#">Overview</a></li>
                        <li><a href="#">Premium Plans</a></li>
                        <li><a href="#">Affiliate Program</a></li>
                        <li><a href="#">Promotions</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>COMPANY</h5>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Partnerships</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>SOCIAL</h5>
                    <ul>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-copyright">&copy; 2025 Code CiWy — Learn coding</div>
        </div>
    </div>
    <!--JS -->
    <!-- seluruh kode JS dibungkus dalam IIFE (Immediately Invoked Function Expression) bentuknya FUNCTION -->
    <!-- fungsi yg lgsg dipanggil sendiri ketika halaman dimuat, agar variabel di dlmnya tidak mencemari global scope(window) -->
    <script>
        (function() { 
            // ambil elemen container kartu dan tombol scroll
            const container = document.getElementById('cardContainer');
            // jarak scroll per klik tombol, bisa disesuaikan
            const leftBtn = document.getElementById('scrollLeftBtn');
            // ketika tombol scroll kiri/kanan diklik, container akan bergeser ke kiri/kanan sejauh scrollDistance dengan animasi smooth
            const rightBtn = document.getElementById('scrollRightBtn');
            // tambahkan event listener untuk drag/swipe pada container kartu agar pengguna bisa geser dengan mouse/touch drag selain tombol
            const scrollDistance = 300;
            // validasi elemen ada sebelum tambahkan event listener, agar ga error kl elemen ga ditemukan
            
            //klik tombol kiri buat scroll ke kiri
            if (leftBtn && rightBtn && container) {
                leftBtn.onclick = () => container.scrollBy({ 
                    left: -scrollDistance, //(-) ke kiri
                    behavior: 'smooth' 
                    //buat animasi scroll smooth
                });
                //klik tombol kanan buat scroll ke kanan
                rightBtn.onclick = () => container.scrollBy({
                    left: scrollDistance, 
                    //(+) ke kanan
                    behavior: 'smooth' 
                });
            }
            // buat Drag to Scroll
            // fitur ini buat pengguna men-drag kartu dengan mouse,
            // cara kerjanya: rekam posisi mouse saat ditekan, lalu hitung
           
            //flag: apakah tombol mause lg ditekan
            let isDown = false,
                startX, scrollLeft; 
                //posisi x mouse saat pertama kali di tekan
                //nilai scrollleft container saat pertama kali di tekan, buat jadi patokan hitung geseran
            
            //'mousedown': terpicu saat tombol mouse ditekan di atas container.
            container.addEventListener('mousedown', (e) => {
                isDown = true;
                container.style.cursor = 'grabbing';
                startX = e.pageX - container.offsetLeft; 
                //posisi x mouse relatif ke container
                scrollLeft = container.scrollLeft; 
                //posisi scroll saat ini
            });
            //'mouseleave': terpicu saat mouse keluar dari area container.
            container.addEventListener('mouseleave', () => {
                isDown = false;
                container.style.cursor = 'grab';
            });
            //'mouseup': terpicu saat tombol mouse dilepas.
            container.addEventListener('mouseup', () => {
                isDown = false;
                container.style.cursor = 'grab';
            });
            //'mousemove': terpicu saat mouse digerakkan di atas container.
            container.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const walk = (e.pageX - container.offsetLeft - startX) * 1.3; 
                //jarak geser x faktor kecepatan
                container.scrollLeft = scrollLeft - walk; 
                //scroll berlawanan arah drag
            });
        })(); 
        // IIFE dipanggil langsung di sini
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>