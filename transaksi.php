<?php
function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * ($diskon / 100));
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kasir Sederhana</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        .card {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #e9ecef;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Kasir Sederhana</h2>

    <form method="POST">
        <input type="number" name="harga" placeholder="Harga Barang" required>
        <input type="number" name="diskon" placeholder="Diskon %" required>
        <input type="number" name="bayar" placeholder="Uang Bayar" required>
        <button type="submit">Proses</button>
    </form>

    <?php
    if (isset($_POST['harga'])) {

        $harga = $_POST['harga'];
        $diskon = $_POST['diskon'];
        $bayar = $_POST['bayar'];

        $total = hitungDiskon($harga, $diskon);
        $kembalian = hitungKembalian($bayar, $total);

        echo "<div class='hasil'>";
        echo "Total: Rp " . number_format($total) . "<br>";
        echo "Bayar: Rp " . number_format($bayar) . "<br>";
        echo "Kembalian: Rp " . number_format($kembalian);
        echo "</div>";
    }
    ?>

</div>

</body>
</html>