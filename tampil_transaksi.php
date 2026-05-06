<?php
session_start();
if (!isset($_SESSION['role'])) { header("location:login.php"); exit; }
include "koneksi.php";

$filter = "";
if (!empty($_GET['dari']) && !empty($_GET['sampai'])) {
    $dari   = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $filter = "WHERE DATE(tanggal) BETWEEN '$dari' AND '$sampai'";
}

$data   = mysqli_query($conn, "SELECT t.*, u.username FROM transaksi t JOIN users u ON t.user_id=u.id_user $filter ORDER BY t.id_transaksi DESC");
$omzet  = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(total) FROM transaksi $filter"))[0] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f0f2f5;}</style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📊 Laporan Transaksi</h4>
        <a href="admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
    </div>

    <!-- Filter Tanggal -->
    <div class="card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label">Dari</label>
                <input type="date" name="dari" class="form-control" value="<?= $_GET['dari'] ?? '' ?>">
            </div>
            <div class="col-auto">
                <label class="form-label">Sampai</label>
                <input type="date" name="sampai" class="form-control" value="<?= $_GET['sampai'] ?? '' ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Filter</button>
                <a href="tampil_transaksi.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="alert alert-success">
        💰 Total Omzet: <strong>Rp <?= number_format($omzet,0,',','.') ?></strong>
    </div>

    <div class="card">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>#</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Bayar</th><th>Kembalian</th><th>Detail</th></tr>
            </thead>
            <tbody>
            <?php $no=1; while ($d = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($d['tanggal'])) ?></td>
                    <td><?= $d['username'] ?></td>
                    <td>Rp <?= number_format($d['total'],0,',','.') ?></td>
                    <td>Rp <?= number_format($d['bayar'],0,',','.') ?></td>
                    <td>Rp <?= number_format($d['kembalian'],0,',','.') ?></td>
                    <td><a href="struk.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-info btn-sm text-white">Struk</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>