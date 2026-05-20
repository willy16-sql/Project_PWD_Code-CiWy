<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}
include 'koneksi.php';


// Ambil semua data member
$result = $koneksi->query("SELECT id, username, password, streak, last_streak_date FROM member ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 2rem;
        }
        body::before {
            content: "";
            position: fixed; top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.7); z-index:-1;
        }
        .admin-card {
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 2rem;
            color: white;
            max-width: 1100px;
            margin: auto;
        }
        .table-dark-custom {
            background: rgba(0,0,0,0.5);
            color: white;
        }
        .table-dark-custom th { color: #facc15; }
        .btn-warning { background: #facc15; color: #0f172a; font-weight: bold; }
        .btn-warning:hover { background: #eab308; }
        .btn-logout { background: #ef4444; color: white; border-radius: 20px; padding: 0.4rem 1.2rem; text-decoration: none; }
        .btn-logout:hover { background: #dc2626; }
    </style>
</head>
<body>
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fas fa-user-cog"></i> Admin Panel</h3>
        <div>
            <span class="text-warning me-2"><?= $_SESSION['admin_username'] ?></span>
            <a href="admin_logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    <div class="mb-3">
        <a href="admin_tambah.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Member</a>
    </div>

    <table class="table table-dark-custom table-hover table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password (Hash)</th>
                <th>Streak</th>
                <th>Last Streak Date</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><small><?= htmlspecialchars($row['password']) ?></small></td>
                <td><?= $row['streak'] ?></td>
                <td><?= $row['last_streak_date'] ?? '-' ?></td>
                <td>
                    <a href="admin_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                    <a href="admin_hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus member ini?')"><i class="fas fa-trash"></i> Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>