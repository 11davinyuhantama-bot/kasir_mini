<?php
include "koneksi.php";

/* ===== FUNCTION HARUS DI ATAS ===== */
function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * ($diskon / 100));
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

/* ===== PROSES INSERT ===== */
if (isset($_POST['harga'])) {

    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $bayar = $_POST['bayar'];

    $total = hitungDiskon($harga, $diskon);
    $kembalian = hitungKembalian($bayar, $total);

    $query = mysqli_query($conn,
        "INSERT INTO transaksi (tanggal, total, bayar, kembalian, id_user)
        VALUES (NOW(), '$total', '$bayar', '$kembalian', '1')"
    );

    if ($query) {
        echo "<div style='color:green'>Transaksi berhasil</div>";
    } else {
        echo "<div style='color:red'>Gagal: " . mysqli_error($conn) . "</div>";
    }
}
?>
