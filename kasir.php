<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
    header("location:login.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f0f2f5;}</style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>🛒 Kasir Mini</h4>
        <div>
            <span class="me-2">👤 <?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="card text-center p-5">
                <div style="font-size:3rem">🔥</div>
                <h5 class="mt-2">Transaksi</h5>
                <p class="text-muted">Proses penjualan barang</p>
                <a href="transaksi.php" class="btn btn-success btn-lg">Mulai Transaksi</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>