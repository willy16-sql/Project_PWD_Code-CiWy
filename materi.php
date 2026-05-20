<?php
session_start();

//cek apakah user sudah login atau belum, klo udah redirect ke halaman login
if (!isset($_SESSION['member_login'])) {
    header("Location: halaman_login.php");
    exit;
}

include 'koneksi.php';
include 'streak_functions.php';
updateUserStreak($_SESSION['user_id'], $koneksi);

// ambil parameter dari URL
// id: id materi (0 untuk HTML, 1 untuk CSS)
// type: tampilan yg aktif, 'materi'/kuis, default 'materi'
// bab: nomor bab (default 1)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'materi';
$bab = isset($_GET['bab']) ? (int)$_GET['bab'] : 0;

// daftar materi
$materi_list = [
    0 => ["name" => "🌐 HTML", "desc" => "HTML (Hyper Text Markup Language) digunakan untuk membuat struktur dasar sebuah website. HTML mengatur elemen seperti judul, paragraf, gambar, tabel, dan tombol agar halaman web dapat ditampilkan dengan rapi di browser."],
    1 => ["name" => "🎨 CSS", "desc" => "CSS (Cascading Style Sheets) berfungsi untuk mempercantik tampilan website. Dengan CSS, kita bisa mengatur warna, font, ukuran, layout, animasi, dan desain agar website terlihat lebih menarik dan responsif."],
    2 => ["name" => "⚡ JavaScript", "desc" => "JavaScript digunakan untuk membuat website menjadi interaktif dan dinamis. Bahasa ini memungkinkan fitur seperti popup, validasi form, slideshow, hingga game dan animasi berjalan langsung di browser."],
    3 => ["name" => "🐘 PHP", "desc" => "PHP adalah bahasa pemrograman yang sering digunakan untuk pengembangan website berbasis server. PHP dapat mengelola data, login pengguna, koneksi database, dan membuat halaman web menjadi dinamis."],
    4 => ["name" => "🗄️ MySQL", "desc" => "MySQL merupakan sistem manajemen database yang digunakan untuk menyimpan dan mengelola data website atau aplikasi. Data seperti akun pengguna, produk, nilai, dan transaksi dapat disimpan dengan terstruktur menggunakan MySQL."],
    5 => ["name" => "🐍 Python", "desc" => "Python adalah bahasa pemrograman yang terkenal karena sintaksnya sederhana dan mudah dipahami. Python sering digunakan dalam pengembangan aplikasi, data science, kecerdasan buatan (AI), otomatisasi, dan machine learning."],
    6 => ["name" => "⚙️ C++", "desc" => "C++ adalah bahasa pemrograman yang memiliki performa cepat dan sering digunakan untuk membuat software, game, dan sistem operasi. Bahasa ini juga banyak dipelajari untuk memahami dasar logika dan struktur pemrograman."]
];

//ambil data dari materi yang lagi dikerjain, fallback ke materi pertama klo id tidak valid
$current = $materi_list[$id] ?? $materi_list[0];

//untuk menentukan path file PDF materi berdasarkan id bahasa dan nomor bab
//mapping manual karena tiap bahasan punya folder yg beda
//fungsi ini mencoba beberapa kemungkinan nama file sebagai fallback klo nama file utama tidak cocok
function getPdfPath($id_bahasa, $bab)
{
    //mapping id bahasa
    $map = [
        0 => ['folder' => 'html', 'file' => "html_{$bab}.pdf"],
        1 => ['folder' => 'css', 'file' => "{$bab}_css.pdf"],
        2 => ['folder' => 'javascript', 'file' => "{$bab}_JS.pdf"],
        3 => ['folder' => 'php', 'file' => "{$bab}_php.pdf"],
        4 => ['folder' => 'mysql', 'file' => "{$bab}_mysql.pdf"],
        5 => ['folder' => 'python', 'file' => "{$bab}_python.pdf"],
        6 => ['folder' => 'c++', 'file' => "{$bab}_c.pdf"]
    ];

    $folder = $map[$id_bahasa]['folder'];
    $file = $map[$id_bahasa]['file'];
    $path = "materi/{$folder}/{$file}";

    //kl file tidak ditemukan, coba berbagai kemungkinan nama file
    if (!file_exists($path)) {
        // Coba format: bab.pdf (contoh: 1.pdf)
        $path = "materi/{$folder}/{$bab}.pdf";
    }
    if (!file_exists($path)) {
        //format: nama_folder_bab.pdf (contoh: cpp_1.pdf)
        $path = "materi/{$folder}/{$folder}_{$bab}.pdf";
    }
    if (!file_exists($path)) {
        //format: bab_nama_folder.pdf (contoh: 1_cpp.pdf)
        $path = "materi/{$folder}/{$bab}_{$folder}.pdf";
    }
    if (!file_exists($path)) {
        //format: materi_bab.pdf (contoh: materi_1.pdf)
        $path = "materi/{$folder}/materi_{$bab}.pdf";
    }
    
    //balikin path kl file ditemukan, null kl ga ada
    return file_exists($path) ? $path : null;
}

//mengembalikan judul bab materi id bahasa dan nomor bab
//ditampilin di sidebar tiap bab
//index array dari 0, tapi $bab dimulai dari 1
function getJudulBabMateri($id_bahasa, $bab)
{
    $judul = [
        0 => ['Pengertian HTML & Struktur Dokumen', 'Formatting, Links & Media HTML'],
        1 => ['Dasar CSS', 'Margin, Padding & Border'],
        2 => ['Dasar JavaScript', 'Dasar JavaScript Lanjutan', 'Percabangan & Perulangan', 'Functions & Scope', 'Arrays & Objects'],
        3 => ['Pengertian PHP & Sintaks Dasar', 'Variabel & Operator', 'Percabangan & Perulangan', 'Array & Fungsi'],
        4 => ['MySQL Dasar', 'MySQL Dasar Lanjutan'],
        5 => ['Dasar Python & Variabel', 'Percabangan & Perulangan'],
        6 => ['Dasar C++','Percabangan & Perulangan Array', 'Struktur Data', 'Variabel, Tipe Data, Operasi C++']
    ];
    //fallback ke "materi bab N" klo judul tidak ada
    return $judul[$id_bahasa][$bab - 1] ?? "Materi Bab {$bab}";
}

// fungsi get judul bab
// sidebar kuis
function getJudulBabKuis($id_bahasa, $bab)
{
    $judul = [
        0 => ['Dasar HTML', 'HTML Lanjutan'],
        1 => ['Dasar CSS', 'CSS Lanjutan'],
        2 => ['Dasar JavaScript', 'Dasar JavaScript Lanjutan', 'Percabangan & Perulangan', 'Functions & Scope', 'Arrays & Objects'],
        3 => ['Dasar PHP', 'PHP Lanjutan'],
        4 => ['Dasar MySQL', 'MySQL Lanjutan'],
        5 => ['Dasar Python', 'Python Lanjutan'],
        6 => ['Dasar C++', 'Percabangan & Perulangan Array', 'Struktur Data', 'Variabel, Tipe Data, Operasi C++']
    ];
    return $judul[$id_bahasa][$bab - 1] ?? "Kuis Bab {$bab}";
}

// fungsi total bab
// kembaliin total jumlah bab buat tiap bahasa
// dipake untuk ngontrol berapa link bab yang ditampilkan di sidebar
// tiap bahasa punya jumlah bab yang beda
function getTotalBab($id_bahasa)
{
    $total = [0 => 2, 1 => 2, 2 => 5, 3 => 2, 4 => 2, 5 => 2, 6 => 4];
    return $total[$id_bahasa] ?? 2;
}

// ambil total bab untuk materi yang lagi dibuka
$total_bab = getTotalBab($id);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <!-- judul tab browser -->
    <title><?= $current['name'] ?> | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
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

        .card {
            background: rgba(0, 0, 0, 0.6);
            max-width: 1200px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 20px;
            color: white;
        }

        .btn-back-dashboard {
            background: #3de87c;
            color: black;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-block;
            width: fit-content;
            margin-bottom: 15px;
        }

        .btn-back-dashboard:hover {
            background: #16a34a;
            color: white;
        }

        .tab-nav {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tab {
            background: #334155;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }

        .tab.aktif {
            background: #22c55e;
            color: black;
        }

        .layout-dua-kolom {
            display: flex;
            gap: 25px;
            margin-top: 15px;
        }

        .sidebar {
            flex: 1.2;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            padding: 15px;
        }

        .konten {
            flex: 3;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 12px;
            padding: 20px;
            min-height: 500px;
        }

        .subbab-link {
            background: #334155;
            padding: 12px 16px;
            margin: 15px 0;
            border-radius: 15px;
            text-decoration: none;
            color: white;
            display: block;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .subbab-link:hover {
            background: #22c55e;
            color: black;
            transform: translateX(5px);
        }

        .subbab-link.aktif {
            background: #22c55e;
            color: black;
        }

        .close-link {
            text-align: right;
            margin-bottom: 15px;
        }

        .close-link a {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid #22c55e;
            padding: 5px 12px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
        }

        .close-link a:hover {
            background: #22c55e;
            color: black;
        }

        .pdf-container iframe {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 12px;
        }

        .kuis-info {
            text-align: center;
            padding: 50px;
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .layout-dua-kolom {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <!-- tombol balik ke dashboard -->
        <a href="dashboard.php" class="btn-back-dashboard">← Dashboard</a>
        
        <!-- nama dan deskripsi materi yang lagi dibuka -->
        <h2 style="color: #22c55e;"><?= $current['name'] ?></h2>
        <p><?= $current['desc'] ?></p>
        <!-- navigasi materi/kuis -->
        <div class="tab-nav">
            <a href="?id=<?= $id ?>&type=materi" class="tab <?= $type == 'materi' ? 'aktif' : '' ?>">📖 Materi</a>
            <a href="?id=<?= $id ?>&type=kuis" class="tab <?= $type == 'kuis' ? 'aktif' : '' ?>">👨‍💻 Quiz</a>
        </div>

        <!-- halaman materi -->
        <?php if ($type == 'materi'): ?>
            <div class="layout-dua-kolom">
                <!-- sidebar kiri: daftar bab materi -->
                <div class="sidebar">
                    <!-- Loop dari 1 sampai $total_bab (berbeda per bahasa).
                    Class 'aktif' ditambahkan ke bab yang sedang dibuka ($bab == $i) -->
                    <?php for ($i = 1; $i <= $total_bab; $i++): ?>
                        
                        <a href="?id=<?= $id ?>&type=materi&bab=<?= $i ?>" class="subbab-link <?= ($bab == $i) ? 'aktif' : '' ?>">
                            Bab <?= $i ?>: <?= getJudulBabMateri($id, $i) ?>
                        </a>
                    <?php endfor; ?>
                </div>
                <!-- konten kanan: pdf materi / pesan belum pilih materi -->
                <div class="konten">
                    <?php if ($bab == 0): ?>
                        <!-- bab 0 klo belum ada bab yang dipilih -->
                        <div style="text-align:center; padding:50px;">
                            <p>📌 Click on a chapter on the side to start learning.</p>
                        </div>

                        <?php else:
                        //coba cari file PDF untuk bab yang dipilih
                        $pdfPath = getPdfPath($id, $bab);
                        if ($pdfPath): ?>
                            <div class="close-link"><a href="?id=<?= $id ?>&type=materi">✖ Close</a></div>
                            <!-- tombol kembali ke materi tanpa bab -->
                            <div class="pdf-container"><iframe src="<?= $pdfPath ?>"></iframe></div>
                        <?php else: ?>
                            <!-- PDF ga ditemuin (semua fallback di getPdPath() gagal) -->
                            <div style="text-align:center; padding:50px;">
                                <p>📖 This chapter is not available yet.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

        <!-- konten tab kuis -->
        <?php elseif ($type == 'kuis'): ?>
            <!-- sidebar kiri: daftar bab kuis -->
            <div class="layout-dua-kolom">
                <div class="sidebar">
                    <?php for ($i = 1; $i <= $total_bab; $i++): ?>
                        <!-- Link kuis mengarah ke kuis.php (file terpisah), bukan materi.php.
                        Parameter id dan bab dikirim agar kuis.php tahu soal mana yang dimuat -->
                        <a href="kuis.php?id=<?= $id ?>&bab=<?= $i ?>" class="subbab-link">
                            Bab <?= $i ?>: <?= getJudulBabKuis($id, $i) ?>
                        </a>
                    <?php endfor; ?>
                </div>

                <!-- konten kanan: intruksi awal sebelum bab kuis dipilih -->
                <div class="konten">
                    <div class="kuis-info">
                        <i class="fas fa-question-circle" style="font-size: 3rem; color: #facc15; margin-bottom: 15px; display: block;"></i>
                        <p>📝 Choose a chapter to start the quiz</p>
                        <p style="font-size: 12px; color: #94a3b8;">Each chapter has 10 multiple-choice questions</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>
