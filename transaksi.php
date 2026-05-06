<?php
session_start();
if (!isset($_SESSION['role'])) { header("location:login.php"); exit; }
include "koneksi.php";

// Inisialisasi keranjang
if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

// Tambah ke keranjang
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $id     = (int)$_POST['barang_id'];
    $jumlah = (int)$_POST['jumlah'];
    $res    = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang=$id");
    $b      = mysqli_fetch_assoc($res);

    if ($b && $b['stok'] >= $jumlah) {
        $key = 'item_'.$id;
        if (isset($_SESSION['keranjang'][$key])) {
            $_SESSION['keranjang'][$key]['jumlah'] += $jumlah;
        } else {
            $_SESSION['keranjang'][$key] = [
                'id'    => $id,
                'nama'  => $b['nama_barang'],
                'harga' => $b['harga'],
                'jumlah'=> $jumlah
            ];
        }
    }
    header("location:transaksi.php"); exit;
}

// Hapus item keranjang
if (isset($_GET['hapus_item'])) {
    unset($_SESSION['keranjang']['item_'.$_GET['hapus_item']]);
    header("location:transaksi.php"); exit;
}

// Reset keranjang
if (isset($_GET['reset'])) {
    $_SESSION['keranjang'] = [];
    header("location:transaksi.php"); exit;
}

// Hitung total keranjang
$subtotal = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $subtotal += $item['harga'] * $item['jumlah'];
}

$barang_list = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f0f2f5;}</style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🔥 Transaksi Kasir</h4>
        <div>
            <a href="admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
            <a href="transaksi.php?reset=1" class="btn btn-outline-danger btn-sm">🗑 Reset</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pilih Barang -->
        <div class="col-md-5">
            <div class="card p-3">
                <h6>➕ Tambah Item</h6>
                <form method="POST">
                    <input type="hidden" name="aksi" value="tambah">
                    <div class="mb-2">
                        <label class="form-label">Barang</label>
                        <select name="barang_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php while ($b = mysqli_fetch_assoc($barang_list)): ?>
                                <option value="<?= $b['id_barang'] ?>">
                                    <?= htmlspecialchars($b['nama_barang']) ?> — Rp <?= number_format($b['harga'],0,',','.') ?> (stok: <?= $b['stok'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                    </div>
                    <button class="btn btn-primary w-100">Tambah ke Keranjang</button>
                </form>
            </div>
        </div>

        <!-- Keranjang & Bayar -->
        <div class="col-md-7">
            <div class="card p-3">
                <h6>🛒 Keranjang</h6>
                <?php if (empty($_SESSION['keranjang'])): ?>
                    <p class="text-muted text-center py-3">Keranjang kosong</p>
                <?php else: ?>
                    <table class="table table-sm">
                        <thead><tr><th>Barang</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($_SESSION['keranjang'] as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nama']) ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
                                <td>Rp <?= number_format($item['harga']*$item['jumlah'],0,',','.') ?></td>
                                <td><a href="transaksi.php?hapus_item=<?= $item['id'] ?>" class="text-danger">✕</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                    <form method="POST" action="proses_transaksi.php">
                        <div class="row g-2 mt-1">
                            <div class="col-6">
                                <label class="form-label">Diskon (%)</label>
                                <input type="number" name="diskon" class="form-control" value="0" min="0" max="100" id="inputDiskon">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Uang Bayar (Rp)</label>
                                <input type="number" name="bayar" class="form-control" min="0" required id="inputBayar">
                            </div>
                        </div>
                        <div class="mt-2 p-2 bg-light rounded">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <strong>Rp <?= number_format($subtotal,0,',','.') ?></strong>
                            </div>
                            <div class="d-flex justify-content-between" id="rowDiskon">
                                <span>Diskon:</span><strong id="nilaiDiskon">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total Bayar:</span>
                                <strong class="text-success" id="nilaiTotal">Rp <?= number_format($subtotal,0,',','.') ?></strong>
                            </div>
                        </div>
                        <input type="hidden" name="subtotal" value="<?= $subtotal ?>">
                        <button class="btn btn-success w-100 mt-2">💳 Proses Pembayaran</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
const subtotal = <?= $subtotal ?>;
document.getElementById('inputDiskon').addEventListener('input', hitung);
function hitung() {
    const diskon = parseFloat(document.getElementById('inputDiskon').value) || 0;
    const potongan = subtotal * (diskon / 100);
    const total = subtotal - potongan;
    document.getElementById('nilaiDiskon').textContent = 'Rp ' + potongan.toLocaleString('id-ID');
    document.getElementById('nilaiTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
</body>
</html>