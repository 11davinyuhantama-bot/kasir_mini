<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:login.php"); exit;
}
include "koneksi.php";

// Hitung ringkasan
$total_barang   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM barang"))[0];
$total_transaksi= mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transaksi"))[0];
$total_omzet    = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(total) FROM transaksi"))[0] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f0f2f5; }
        .header { background:#fff; padding:16px 24px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-bottom:30px; display:flex; justify-content:space-between; align-items:center; }
        .stat-card { border-radius:12px; padding:20px; color:#fff; }
    </style>
</head>
<body>
<div class="header">
    <div><strong>🛒 Kasir Mini</strong> &nbsp;<span class="text-muted">Dashboard Admin</span></div>
    <div>
        <a href="barang.php" class="btn btn-primary btn-sm">Barang</a>
        <a href="transaksi.php" class="btn btn-success btn-sm">Transaksi</a>
        <a href="tampil_transaksi.php" class="btn btn-info btn-sm text-white">Laporan</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>

<div class="container">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card bg-primary">
                <div style="font-size:2rem">📦</div>
                <h3><?= $total_barang ?></h3>
                <p class="mb-0">Total Barang</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-success">
                <div style="font-size:2rem">🧾</div>
                <h3><?= $total_transaksi ?></h3>
                <p class="mb-0">Total Transaksi</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-warning">
                <div style="font-size:2rem">💰</div>
                <h3>Rp <?= number_format($total_omzet,0,',','.') ?></h3>
                <p class="mb-0">Total Omzet</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div style="font-size:2.5rem">📦</div>
                <h5 class="mt-2">Barang</h5>
                <p class="text-muted">Kelola data barang</p>
                <a href="barang.php" class="btn btn-primary">Buka</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div style="font-size:2.5rem">🔥</div>
                <h5 class="mt-2">Transaksi</h5>
                <p class="text-muted">Data penjualan</p>
                <a href="transaksi.php" class="btn btn-success">Buka</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div style="font-size:2.5rem">📊</div>
                <h5 class="mt-2">Laporan</h5>
                <p class="text-muted">Lihat laporan sistem</p>
                <a href="tampil_transaksi.php" class="btn btn-info text-white">Lihat</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>