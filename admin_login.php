<?php
session_start();
if (isset($_SESSION['admin_login'])) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Code CiWy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('bg.gif');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body::before {
            content: "";
            position: fixed; top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.7); z-index:-1;
        }
        .login-card {
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            border: 1px solid rgba(255,215,0,0.3);
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            color: white;
        }
        .login-card h3 { color: #facc15; }
        .btn-login { background: #facc15; color: #0f172a; font-weight: bold; border-radius: 40px; }
        .btn-login:hover { background: #eab308; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="text-center mb-4"><i class="fas fa-user-shield"></i> Admin Login</h3>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <form action="prosesLoginAdmin.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="admin" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-login w-100">Login</button>
    </form>
    <div class="text-center mt-3">
        <a href="halaman_login.php" class="text-warning">← Login Member</a>
    </div>
</div>
</body>
</html>
