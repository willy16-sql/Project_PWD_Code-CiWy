<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Add Member | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: -1;
        }
        .admin-card {
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 2rem;
            color: white;
            max-width: 500px;
            width: 90%;
            margin: 2rem auto;
            border: 1px solid rgba(255,215,0,0.3);
            position: relative;
            z-index: 1;
        }
        .text-warning { color: #facc15 !important; }
        .btn-success { background: #ffc547; border: none; font-weight: bold; }
        .btn-success:hover { background: #ffe855; }
        .btn-secondary { background: #475569; border: none; }
        .btn-secondary:hover { background: #334155; }
        .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,215,0,0.3);
            color: white;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.2);
            border-color: #facc15;
            box-shadow: 0 0 0 0.2rem rgba(250,204,21,0.25);
            color: white;
        }
        .form-label { color: #e2e8f0; font-weight: 500; }
    </style>
</head>
<body>
<div class="admin-card">
    <h3 class="text-warning mb-4"><i class="fas fa-user-plus"></i> Add Member</h3>
    <form action="admin_proses_tambah.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Save</button>
    </form>
    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back</a>
</div>
</body>
</html>
