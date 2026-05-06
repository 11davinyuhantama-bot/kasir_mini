<?php
session_start();
if (!isset($_SESSION['role'])) { header("location:login.php"); exit; }
include "koneksi.php";

// Tambah barang
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];
    mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', $harga, $stok)");
    header("location:barang.php?msg=tambah"); exit;
}

// Update barang
if (isset($_POST['aksi']) && $_POST['aksi'] == 'edit') {
    $id    = (int)$_POST['id'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];
    mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', harga=$harga, stok=$stok WHERE id_barang=$id");
    header("location:barang.php?msg=edit"); exit;
}

// Hapus barang
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang=$id");
    header("location:barang.php?msg=hapus"); exit;
}

// Ambil data edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

$data = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f0f2f5;}</style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📦 Data Barang</h4>
        <a href="admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success py-2">
            <?= ['tambah'=>'Barang berhasil ditambahkan!','edit'=>'Barang berhasil diupdate!','hapus'=>'Barang berhasil dihapus!'][$_GET['msg']] ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h6><?= $edit_data ? '✏️ Edit Barang' : '➕ Tambah Barang' ?></h6>
        <form method="POST">
            <input type="hidden" name="aksi" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id_barang'] ?>">
            <?php endif; ?>
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Barang"
                           value="<?= $edit_data['nama_barang'] ?? '' ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="harga" class="form-control" placeholder="Harga"
                           value="<?= $edit_data['harga'] ?? '' ?>" required min="0">
                </div>
                <div class="col-md-2">
                    <input type="number" name="stok" class="form-control" placeholder="Stok"
                           value="<?= $edit_data['stok'] ?? '' ?>" required min="0">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-<?= $edit_data ? 'warning' : 'primary' ?> w-100">
                        <?= $edit_data ? 'Update' : 'Simpan' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>#</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php $no=1; while ($d = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
                    <td>Rp <?= number_format($d['harga'],0,',','.') ?></td>
                    <td>
                        <span class="badge bg-<?= $d['stok'] < 5 ? 'danger' : 'success' ?>">
                            <?= $d['stok'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="barang.php?edit=<?= $d['id_barang'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="barang.php?hapus=<?= $d['id_barang'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>