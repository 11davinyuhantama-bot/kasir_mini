<?php
session_start();
if (!isset($_SESSION['role'])) { header("location:login.php"); exit; }
include "koneksi.php";

$id  = (int)$_GET['id'];
$trx = mysqli_fetch_assoc(mysqli_query($conn, "SELECT t.*, u.username FROM transaksi t JOIN users u ON t.user_id=u.id_user WHERE t.id_transaksi=$id"));
$detail = mysqli_query($conn, "SELECT d.*, b.nama_barang FROM detail_transaksi d JOIN barang b ON d.barang_id=b.id_barang WHERE d.transaksi_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f0f2f5;}
        .struk{max-width:400px;margin:30px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.1);}
        .struk hr{border-style:dashed;}
    </style>
</head>
<body>
<div class="struk">
    <h5 class="text-center">🛒 KASIR MINI</h5>
    <p class="text-center text-muted mb-1" style="font-size:13px">
        <?= date('d M Y H:i', strtotime($trx['tanggal'])) ?><br>
        Kasir: <?= $trx['username'] ?>
    </p>
    <hr>
    <?php while ($d = mysqli_fetch_assoc($detail)): ?>
        <div class="d-flex justify-content-between" style="font-size:14px">
            <span><?= htmlspecialchars($d['nama_barang']) ?> x<?= $d['jumlah'] ?></span>
            <span>Rp <?= number_format($d['subtotal'],0,',','.') ?></span>
        </div>
    <?php endwhile; ?>
    <hr>
    <div class="d-flex justify-content-between"><span>Total</span><strong>Rp <?= number_format($trx['total'],0,',','.') ?></strong></div>
    <div class="d-flex justify-content-between"><span>Bayar</span><span>Rp <?= number_format($trx['bayar'],0,',','.') ?></span></div>
    <div class="d-flex justify-content-between text-success"><span>Kembalian</span><strong>Rp <?= number_format($trx['kembalian'],0,',','.') ?></strong></div>
    <hr>
    <p class="text-center text-muted" style="font-size:12px">Terima kasih telah berbelanja! 🙏</p>
    <div class="d-flex gap-2">
        <a href="transaksi.php" class="btn btn-primary w-100">Transaksi Baru</a>
        <button onclick="window.print()" class="btn btn-outline-secondary w-100">🖨 Print</button>
    </div>
</div>
</body>
</html>