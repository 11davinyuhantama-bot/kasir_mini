<?php session_start();
if (isset($_SESSION['role'])) {
    header("location:" . ($_SESSION['role'] == 'admin' ? 'admin.php' : 'kasir.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kasir Mini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="card p-4" style="width:360px">
    <h4 class="text-center mb-1">🛒 Kasir Mini</h4>
    <p class="text-center text-muted mb-4">Sistem Kasir Sekolah</p>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2">Username atau password salah!</div>
    <?php endif; ?>
    <form method="POST" action="proses_login.php">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>