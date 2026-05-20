<?php
// streak_functions.php
// Fungsi untuk update streak login harian

function updateUserStreak($userId, $koneksi) {
    // Ambil data streak terakhir
    $stmt = $koneksi->prepare("SELECT streak, last_streak_date FROM member WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) return;
    $row = $result->fetch_assoc();
    $stmt->close();

    $today = date('Y-m-d');
    $lastDate = $row['last_streak_date'];
    $currentStreak = (int)$row['streak'];

    // Tentukan streak baru
    if ($lastDate === $today) {
        // Sudah update hari ini, tidak perlu diubah
        // Simpan streak ke session untuk tampilan
        $_SESSION['streak'] = $currentStreak;
        return;
    }

    $newStreak = 1; // default reset
    if ($lastDate === date('Y-m-d', strtotime('-1 day'))) {
        // Kemarin, maka lanjutkan
        $newStreak = $currentStreak + 1;
    }

    // Update database
    $stmt = $koneksi->prepare("UPDATE member SET streak = ?, last_streak_date = ? WHERE id = ?");
    $stmt->bind_param("isi", $newStreak, $today, $userId);
    $stmt->execute();
    $stmt->close();

    // Simpan ke session untuk dipakai di halaman
    $_SESSION['streak'] = $newStreak;
}
