<?php
session_start();
if (!isset($_SESSION['role'])) { header("location:login.php"); exit; }
include "koneksi.php";

if (!empty($_SESSION['keranjang']) && isset($_POST['bayar'])) {
    $diskon   = (float)$_POST['diskon'];
    $bayar    = (int)$_POST['bayar'];
    $subtotal = (int)$_POST['subtotal'];

    // Hitung total setelah diskon
    $potongan  = $subtotal * ($diskon / 100);
    $total     = $subtotal - $potongan;
    $kembalian = $bayar - $total;

    // Validasi bayar
    if ($bayar < $total) {
        header("location:transaksi.php?error=kurang"); exit;
    }

    // Simpan transaksi
    $user_id = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO transaksi (total, bayar, kembalian, user_id) VALUES ($total, $bayar, $kembalian, $user_id)");
    $transaksi_id = mysqli_insert_id($conn);

    // Simpan detail & kurangi stok
    foreach ($_SESSION['keranjang'] as $item) {
        $bid      = $item['id'];
        $jumlah   = $item['jumlah'];
        $harga    = $item['harga'];
        $subtotal_item = $harga * $jumlah;
        mysqli_query($conn, "INSERT INTO detail_transaksi (transaksi_id, barang_id, jumlah, harga, subtotal)
                             VALUES ($transaksi_id, $bid, $jumlah, $harga, $subtotal_item)");
        mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = $bid");
    }

    $_SESSION['keranjang'] = [];
    header("location:struk.php?id=$transaksi_id"); exit;
}
header("location:transaksi.php");
?>