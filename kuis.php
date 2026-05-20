<?php
session_start();

//ngecek apakah user sudah login sebagai member, klo belum langsung arahkan ke halaman login
if (!isset($_SESSION['member_login'])) {
    header("Location: halaman_login.php");
    exit;
}

/*ambil parameter dari URL
*id: id materi (0 untuk HTML, 1 untuk CSS)
*bab: nomor bab (default 1)
*soal: nomor soal (default 1)
*/

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$bab = isset($_GET['bab']) ? (int)$_GET['bab'] : 1;
$soal_ke = isset($_GET['soal']) ? (int)$_GET['soal'] : 1;
$jawab_submit = isset($_POST['submit_jawaban']) ? true : false;

//daftar materi dan soal kuis per bab yg tersedia
$materi_list = [
    0 => ["name" => "🌐 HTML", "desc" => "Dasar kerangka web modern"],
    1 => ["name" => "🎨 CSS", "desc" => "Styling & layout responsif"],
    2 => ["name" => "⚡ JavaScript", "desc" => "Interaktif & DOM manipulation"],
    3 => ["name" => "🐘 PHP", "desc" => "Backend & database terintegrasi"],
    4 => ["name" => "🗄️ MySQL", "desc" => "Database management"],
    5 => ["name" => "🐍 Python", "desc" => "Pemrograman serbaguna"],
    6 => ["name" => "⚙️ C++", "desc" => "Pemrograman performa tinggi"]
];

//ambil data materi berdasarkan id, klo id ga valid, ambil materi pertama sebagai default
$current = $materi_list[$id] ?? $materi_list[0];

// soal latihan untuk setiap bab, disimpan dalam array multidimensi
$soal_kuis = [
    0 => [ // HTML
        1 => [
            ['pertanyaan' => 'Apa fungsi dari tag &lt;a&gt; dalam HTML?', 'pilihan' => ['Menampilkan gambar', 'Membuat hyperlink', 'Membuat paragraf'], 'jawaban' => 1],
            ['pertanyaan' => 'Manakah sintaks yang benar untuk membuat heading paling besar?', 'pilihan' => ['&lt;h6&gt;Judul&lt;/h6&gt;', '&lt;heading&gt;Judul&lt;/heading&gt;', '&lt;h1&gt;Judul&lt;/h1&gt;'], 'jawaban' => 2],
            ['pertanyaan' => 'Attribute manakah yang digunakan untuk menentukan alamat tujuan link?', 'pilihan' => ['src', 'href', 'link'], 'jawaban' => 1],
            ['pertanyaan' => 'Tag apa yang digunakan untuk membuat paragraf?', 'pilihan' => ['&lt;p&gt;', '&lt;para&gt;', '&lt;pg&gt;'], 'jawaban' => 0],
            ['pertanyaan' => 'Tag &lt;ul&gt; digunakan untuk membuat...', 'pilihan' => ['Tabel', 'Daftar berurutan', 'Daftar tak berurutan'], 'jawaban' => 2],
            ['pertanyaan' => 'Bagaimana cara membuat teks menjadi tebal (bold)?', 'pilihan' => ['&lt;b&gt;teks&lt;/b&gt;', '&lt;i&gt;teks&lt;/i&gt;', '&lt;u&gt;teks&lt;/u&gt;'], 'jawaban' => 0],
            ['pertanyaan' => 'Tag &lt;img&gt; digunakan untuk...', 'pilihan' => ['Membuat link', 'Menampilkan gambar', 'Membuat tabel'], 'jawaban' => 1],
            ['pertanyaan' => 'Attribute src pada tag &lt;img&gt; digunakan untuk...', 'pilihan' => ['Menentukan sumber gambar', 'Menentukan ukuran gambar', 'Menentukan alt text'], 'jawaban' => 0],
            ['pertanyaan' => 'Tag &lt;br&gt; berfungsi untuk...', 'pilihan' => ['Membuat garis horizontal', 'Membuat baris baru', 'Membuat paragraf'], 'jawaban' => 1],
            ['pertanyaan' => 'Manakah yang merupakan contoh komentar HTML yang benar?', 'pilihan' => ['// komentar', '&lt;!-- komentar --&gt;', '/* komentar */'], 'jawaban' => 1]
        ]
    ],
    1 => [ // CSS
        1 => [
            ['pertanyaan' => 'Manakah syntax CSS yang benar untuk mengubah warna teks menjadi merah?', 'pilihan' => ['p { color: red; }', 'p { text-color: red; }', 'p { font-color: red; }'], 'jawaban' => 0],
            ['pertanyaan' => 'Property CSS untuk memberi warna latar belakang adalah...', 'pilihan' => ['color', 'bgcolor', 'background-color'], 'jawaban' => 2],
            ['pertanyaan' => 'Apa fungsi dari margin dalam CSS?', 'pilihan' => ['Jarak dalam elemen', 'Jarak luar elemen', 'Warna border'], 'jawaban' => 1],
            ['pertanyaan' => 'Cara memilih elemen dengan id="header" dalam CSS adalah...', 'pilihan' => ['.header', '#header', 'header'], 'jawaban' => 1],
            ['pertanyaan' => 'CSS singkatan dari...', 'pilihan' => ['Creative Style Sheets', 'Cascading Style Sheets', 'Computer Style Sheets'], 'jawaban' => 1],
            ['pertanyaan' => 'Property untuk mengatur ketebalan font adalah...', 'pilihan' => ['font-size', 'font-weight', 'font-style'], 'jawaban' => 1],
            ['pertanyaan' => 'Cara menulis CSS inline yang benar adalah...', 'pilihan' => ['&lt;p style="color:red;"&gt;', '&lt;p color="red"&gt;', '&lt;p style=color:red;&gt;'], 'jawaban' => 0],
            ['pertanyaan' => 'Property border digunakan untuk...', 'pilihan' => ['Memberi garis tepi', 'Memberi bayangan', 'Memberi jarak'], 'jawaban' => 0],
            ['pertanyaan' => 'Apa kepanjangan dari RGB?', 'pilihan' => ['Red Green Blue', 'Red Gray Black', 'Real Good Blue'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah yang benar untuk mengatur lebar elemen 50%?', 'pilihan' => ['width: 50%;', 'size: 50%;', 'length: 50%;'], 'jawaban' => 0]
        ]
    ],
    2 => [ // JavaScript
        1 => [
            ['pertanyaan' => 'Apa fungsi utama dari JavaScript?', 'pilihan' => ['Membuat struktur website', 'Membuat website menjadi interaktif', 'Mendesain tampilan website', 'Mengelola database'], 'jawaban' => 1],
            ['pertanyaan' => 'Tag HTML apa yang digunakan untuk menulis JavaScript?', 'pilihan' => ['<javascript>', '<js>', '<script>', '<code>'], 'jawaban' => 2],
            ['pertanyaan' => 'Manakah cara yang benar untuk menampilkan output "Hello World!" ke halaman?', 'pilihan' => ['console.log("Hello World!");', 'document.write("Hello World!");', 'echo "Hello World!";', 'print("Hello World!");'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>document.getElementById("demo").innerHTML = "Hello World!";</code>', 'pilihan' => ['Hello World!', 'demo', 'innerHTML', 'Error'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah contoh statement JavaScript yang benar?', 'pilihan' => ['let x = 5;', 'let x = 5', 'x = 5;', 'Semua benar'], 'jawaban' => 3],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>let nama = "Cilla"; document.write(nama);</code>', 'pilihan' => ['nama', 'Cilla', '"Cilla"', 'Error'], 'jawaban' => 1],
            ['pertanyaan' => 'Simbol apa yang digunakan untuk komentar satu baris di JavaScript?', 'pilihan' => ['<!-- komentar -->', '/* komentar */', '// komentar', '# komentar'], 'jawaban' => 2],
            ['pertanyaan' => 'Manakah yang merupakan komentar multi-baris yang benar?', 'pilihan' => ['// komentar //', '<!-- komentar -->', '/* komentar */', '# komentar #'], 'jawaban' => 2],
            ['pertanyaan' => 'Fungsi document.write() digunakan untuk...', 'pilihan' => ['Membaca file', 'Menulis output ke halaman', 'Membuat variabel', 'Menghapus elemen'], 'jawaban' => 1],
            ['pertanyaan' => 'Statement dalam JavaScript biasanya diakhiri dengan...', 'pilihan' => ['Titik (.)', 'Koma (,)', 'Titik koma (;)', 'Tidak perlu'], 'jawaban' => 2]
        ]
    ],
    3 => [ // PHP
        1 => [
            ['pertanyaan' => 'PHP adalah bahasa pemrograman yang digunakan untuk...', 'pilihan' => ['Membuat website statis', 'Membuat website dinamis', 'Mendesain gambar', 'Mengedit video'], 'jawaban' => 1],
            ['pertanyaan' => 'Tag pembuka PHP yang benar adalah...', 'pilihan' => ['<php>', '<?php', '<?', '<?php ?>'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>&lt;?php echo "Hello World!"; ?&gt;</code>', 'pilihan' => ['Hello World!', '"Hello World!"', 'echo Hello World!', 'Error'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah cara yang benar untuk membuat variabel di PHP?', 'pilihan' => ['$nama = "Cilla";', 'var nama = "Cilla";', 'string nama = "Cilla";', 'nama = "Cilla";'], 'jawaban' => 0],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>&lt;?php $txt = "Belajar PHP"; echo $txt; ?&gt;</code>', 'pilihan' => ['$txt', 'Belajar PHP', '"Belajar PHP"', 'Error'], 'jawaban' => 1],
            ['pertanyaan' => 'Fungsi echo digunakan untuk...', 'pilihan' => ['Memasukkan data', 'Menampilkan output', 'Menghapus data', 'Membuat variabel'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>&lt;?php echo "Selamat Datang"; ?&gt;</code>', 'pilihan' => ['Selamat Datang', '"Selamat Datang"', 'echo Selamat Datang', 'Error'], 'jawaban' => 0],
            ['pertanyaan' => 'Simbol apa yang harus diawali untuk membuat variabel di PHP?', 'pilihan' => ['#', '&', '$', '@'], 'jawaban' => 2],
            ['pertanyaan' => 'PHP termasuk bahasa pemrograman...', 'pilihan' => ['Client-side', 'Server-side', 'Machine level', 'Assembly'], 'jawaban' => 1],
            ['pertanyaan' => 'Manakah contoh variabel yang benar di PHP?', 'pilihan' => ['$angka = 10;', '$angka = "sepuluh";', 'Keduanya benar', 'Keduanya salah'], 'jawaban' => 2]
        ]
    ],
    4 => [ // MySQL
        1 => [
            ['pertanyaan' => 'Apa fungsi dari perintah SELECT dalam MySQL?', 'pilihan' => ['Menghapus data', 'Mengambil data', 'Mengubah data', 'Menambah data'], 'jawaban' => 1],
            ['pertanyaan' => 'Query untuk mengambil semua data dari tabel Customers adalah...', 'pilihan' => ['SELECT ALL FROM Customers;', 'SELECT * FROM Customers;', 'GET * FROM Customers;', 'SHOW Customers;'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa fungsi dari WHERE dalam MySQL?', 'pilihan' => ['Mengurutkan data', 'Memfilter data', 'Menggabungkan tabel', 'Menghapus data'], 'jawaban' => 1],
            ['pertanyaan' => 'Perhatikan query berikut: <br> <code>SELECT * FROM Customers WHERE Country="Indonesia";</code> <br> Query tersebut akan menampilkan...', 'pilihan' => ['Semua data Customers', 'Data Customers dari Indonesia', 'Data Customers selain Indonesia', 'Struktur tabel Customers'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa fungsi dari ORDER BY dalam MySQL?', 'pilihan' => ['Memfilter data', 'Mengurutkan data', 'Mengelompokkan data', 'Menghapus data'], 'jawaban' => 1],
            ['pertanyaan' => 'Perhatikan query berikut: <br> <code>SELECT * FROM Customers ORDER BY CustomerName ASC;</code> <br> ASC berarti urutan...', 'pilihan' => ['Menurun (Z-A)', 'Menaik (A-Z)', 'Acak', 'Terbalik'], 'jawaban' => 1],
            ['pertanyaan' => 'Simbol * pada SELECT * FROM Customers berarti...', 'pilihan' => ['Satu kolom', 'Semua kolom', 'Baris pertama', 'Tabel Customers'], 'jawaban' => 1],
            ['pertanyaan' => 'Manakah query yang benar untuk mengurutkan data berdasarkan Nama secara menurun (Z-A)?', 'pilihan' => ['ORDER BY Nama ASC', 'ORDER BY Nama DESC', 'SORT BY Nama DESC', 'ORDER BY Nama'], 'jawaban' => 1],
            ['pertanyaan' => 'MySQL adalah sistem...', 'pilihan' => ['Manajemen file', 'Manajemen database', 'Manajemen gambar', 'Manajemen jaringan'], 'jawaban' => 1],
            ['pertanyaan' => 'Perhatikan query berikut: <br> <code>SELECT CustomerName, City FROM Customers;</code> <br> Query tersebut akan menampilkan...', 'pilihan' => ['Semua data Customers', 'Hanya kolom CustomerName dan City', 'Struktur tabel Customers', 'Data Customers pertama'], 'jawaban' => 1]
        ]
    ],
    5 => [ // Python
        1 => [
            ['pertanyaan' => 'Python menggunakan apa untuk menandai blok kode?', 'pilihan' => ['Kurung kurawal {}', 'Indentasi (spasi/tab)', 'BEGIN dan END', 'Titik koma (;)'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>if 5 > 2: print("Five is greater than two!")</code>', 'pilihan' => ['Five is greater than two!', 'Error', 'if 5 > 2', 'Tidak ada output'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah cara yang benar untuk membuat variabel di Python?', 'pilihan' => ['$nama = "Esther";', 'var nama = "Esther";', 'nama = "Esther"', 'string nama = "Esther";'], 'jawaban' => 2],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>nama = "Esther" <br> umur = 20 <br> print(umur)</code>', 'pilihan' => ['Esther', '20', '"Esther"', 'Error'], 'jawaban' => 1],
            ['pertanyaan' => 'Tipe data dari kode berikut adalah? <br> <code>angka = 10</code>', 'pilihan' => ['str', 'int', 'float', 'bool'], 'jawaban' => 1],
            ['pertanyaan' => 'Tipe data dari kode berikut adalah? <br> <code>isActive = True</code>', 'pilihan' => ['str', 'int', 'float', 'bool'], 'jawaban' => 3],
            ['pertanyaan' => 'Fungsi print(type(nama)) digunakan untuk...', 'pilihan' => ['Menampilkan nilai variabel', 'Menampilkan tipe data variabel', 'Menghapus variabel', 'Mengubah tipe data'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>text = "Hello Python" <br> print(len(text))</code>', 'pilihan' => ['11', '12', '13', 'Error'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? <br> <code>print(10 > 5)</code>', 'pilihan' => ['10 > 5', 'True', 'False', 'Error'], 'jawaban' => 1],
            ['pertanyaan' => 'Manakah tipe data yang benar untuk menyimpan teks di Python?', 'pilihan' => ['int', 'float', 'str', 'bool'], 'jawaban' => 2]
        ]
    ],
    6 => [ // C++
        1 => [
            ['pertanyaan' => 'Siapa yang mengembangkan bahasa pemrograman C++?', 'pilihan' => ['Dennis Ritchie', 'Bjarne Stroustrup', 'James Gosling', 'Guido van Rossum'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa kepanjangan dari IDE?', 'pilihan' => ['Integrated Development Environment', 'Integrated Design Environment', 'Internal Development Engine', 'Interactive Development Editor'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah header file yang digunakan untuk input/output di C++?', 'pilihan' => ['#include <stdio.h>', '#include <cstdlib>', '#include <iostream>', '#include <string>'], 'jawaban' => 2],
            ['pertanyaan' => 'Fungsi utama yang WAJIB ada di setiap program C++ adalah...', 'pilihan' => ['start()', 'main()', 'execute()', 'program()'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa output dari kode berikut? cout << "Hello World!";', 'pilihan' => ['Hello World!', '"Hello World!"', 'cout Hello World!', 'Error'], 'jawaban' => 0],
            ['pertanyaan' => 'Manakah cara yang benar untuk membuat baris baru di C++?', 'pilihan' => ['cout << "Hello" /n;', 'cout << "Hello" << "/n";', 'cout << "Hello" << endl;', 'cout << "Hello" << newline;'], 'jawaban' => 2],
            ['pertanyaan' => 'Simbol apa yang digunakan untuk komentar satu baris di C++?', 'pilihan' => ['/* komentar */', '<!-- komentar -->', '// komentar', '# komentar'], 'jawaban' => 2],
            ['pertanyaan' => 'Apa output dari kode berikut? cout << "A\\nB";', 'pilihan' => ['A\\nB', 'A B', 'A (baris baru) B', 'Error'], 'jawaban' => 2],
            ['pertanyaan' => 'Manakah ekstensi file untuk program C++?', 'pilihan' => ['.c', '.cpp', '.py', '.java'], 'jawaban' => 1],
            ['pertanyaan' => 'Apa yang dimaksud dengan komentar multi-baris di C++?', 'pilihan' => ['// komentar //', '<!-- komentar -->', '/* komentar */', '# komentar #'], 'jawaban' => 2]
        ]
    ]
];

//ambil daftar soal untuk materi dan bab yang dipilih, jika tidak ada soal, set ke array kosong
$soal_list = isset($soal_kuis[$id][$bab]) ? $soal_kuis[$id][$bab] : [];
$total_soal = count($soal_list);
//ambil data soal berdasarkan nomor soal yang dipilih, jika nomor soal melebihi total soal, set ke null
$soal_data = isset($soal_list[$soal_ke - 1]) ? $soal_list[$soal_ke - 1] : null;

$status = ""; 
//benar atau salah
$pesan = ""; 
//html pesan feedback setelah submit jawaban

if ($jawab_submit && $soal_data) {
    //ambil jawaban user dari form, pastikan di-cast ke integer untuk dibandingkan dengan jawaban di database
    $jawaban_user = isset($_POST['jawaban']) ? (int)$_POST['jawaban'] : -1;
    if ($jawaban_user == $soal_data['jawaban']) {
        //cek apakah soal terakhir sudah dijawab benar, jika ya redirect ke halaman materi, jika belum tampilkan pesan benar dan link ke soal berikutnya
        if ($soal_ke == $total_soal) {
            //redirect ke halaman materi setelah soal terakhir dijawab benar
            header("Location: materi.php?id={$id}&type=materi");
            exit;
        } 
        //kl bukan soal terakhir tapi jawaban benar, tampilkan pesan benar dan link ke soal berikutnya
        else { 
            $status = "benar";
            $pesan = "<div style='background:#22c55e; color:black; padding:15px; border-radius:12px; margin-bottom:20px; text-align:center;'>
                        ✅ <strong>Correct Answer!</strong><br>
                        <a href='?id={$id}&bab={$bab}&soal=" . ($soal_ke + 1) . "' style='color:black; font-weight:bold; display:inline-block; margin-top:10px;'>Next Question »</a>
                      </div>";
        }
    } 
    //jawaban salah, tampilkan pesan salah dan link untuk coba lagi di soal yang sama
    else {
        $status = "salah";
        $pesan = "<div style='background:#dc2626; color:white; padding:15px; border-radius:12px; margin-bottom:20px; text-align:center;'>
                    ❌ <strong>Wrong Answer!</strong><br>
                    <a href='?id={$id}&bab={$bab}&soal={$soal_ke}' style='color:white; font-weight:bold; display:inline-block; margin-top:10px;'>Try Again</a>
                  </div>";
    }
}

//kl soal_ke melebihi total soal, redirect ke halaman materi
if ($soal_ke > $total_soal && $total_soal > 0) {
    header("Location: materi.php?id={$id}&type=materi");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Quiz <?= $current['name'] ?> - Bab <?= $bab ?> | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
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
            max-width: 800px;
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

        .progress-text {
            text-align: right;
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .question-box {
            background: #0f172a;
            padding: 25px;
            border-radius: 15px;
            margin-top: 20px;
        }

        .question-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #facc15;
        }

        .option-label {
            display: block;
            background: #1e293b;
            padding: 12px 15px;
            margin: 10px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .option-label:hover {
            background: #22c55e;
            color: black;
        }

        input[type="radio"] {
            margin-right: 10px;
            cursor: pointer;
        }

        .btn-submit {
            background: #22c55e;
            color: black;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #16a34a;
            color: white;
        }
    </style>
</head>

<body>
    <div class="card">
        <!-- link untuk kembali ke dashboard materi -->
        <a href="materi.php?id=<?= $id ?>&type=kuis" class="btn-back-dashboard">← Back</a>

        <!-- judul kuis dan deskripsi singkat -->
        <h2 style="color: #22c55e;">👨‍💻 Quiz <?= $current['name'] ?> - Bab <?= $bab ?></h2>
        <p><?= $current['desc'] ?></p>

        <?php if ($total_soal > 0 && $soal_data): ?>
            <div class="progress-text">Question <?= $soal_ke ?> of <?= $total_soal ?></div>
            
            <!-- tampilkan soal dan pilihan jawaban, jika sudah submit tampilkan pesan feedback benar/salah dan link untuk lanjut ke soal berikutnya atau coba lagi -->
            <div class="question-box">
                <div class="question-title">📝 <?= $soal_data['pertanyaan'] ?></div>
                <?php if ($status == "benar" || $status == "salah"): ?>
                    <?= $pesan ?>
                <?php else: ?>
                    <!-- form untuk submit jawaban, setiap pilihan jawaban adalah input radio dengan value indeks pilihan, tombol submit untuk mengirim jawaban ke server -->
                    <form method="POST">
                    <?php foreach ($soal_data['pilihan'] as $idx => $pilihan): ?>
                        <label class="option-label">
                            <input type="radio" name="jawaban" value="<?= $idx ?>" required>
                            <?= htmlspecialchars($pilihan) ?>
                        </label>
                    <?php endforeach; ?>
                        <button type="submit" name="submit_jawaban" class="btn-submit">Submit Answer</button>
                    </form>
                <?php endif; ?>
            </div>
            
        <?php else: ?>
            <!-- tampilkan pesan jika tidak ada soal untuk materi/bab yang dipilih -->
            <div class="question-box" style="text-align:center;">
                <p>📝 This quiz will be available soon!</p>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>
