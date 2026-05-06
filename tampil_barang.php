<?php
$data = mysqli_query($conn, "SELECT * FROM barang");
while ($d = mysqli_fetch_array($data)) {
    echo $d['nama_barang']." - Rp ".$d['harga']."<br>";
}
?>
