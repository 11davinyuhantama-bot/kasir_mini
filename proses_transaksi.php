<?php
session_start();
include "koneksi.php";

// Definisikan fungsi dulu
function hitungDiskon($harga, $diskon) {
    $potongan = $harga * ($diskon / 100);
    return $harga - $potongan;
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

if (isset($_POST['harga'])) {
    $harga    = (int)$_POST['harga'];
    $diskon   = (int)$_POST['diskon'];
    $bayar    = (int)$_POST['bayar'];
    $user_id  = $_SESSION['user_id'];

    $total     = hitungDiskon($harga, $diskon);
    $kembalian = hitungKembalian($bayar, $total);

    mysqli_query($conn, "INSERT INTO transaksi (total, bayar, kembalian, user_id) 
                         VALUES ('$total', '$bayar', '$kembalian', '$user_id')");

    echo "Total: Rp $total<br>";
    echo "Kembalian: Rp $kembalian";
}
?>