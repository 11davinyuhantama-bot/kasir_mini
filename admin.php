<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
}

/* HEADER */
.header {
    background: white;
    padding: 15px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

/* CONTAINER */
.container-box {
    max-width: 900px;
    margin: 40px auto;
}

/* CARD */
.card-box {
    background: white;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #ddd;
    text-align: center;
    transition: 0.2s;
}

.card-box:hover {
    transform: translateY(-3px);
}

/* BUTTON */
.btn-simple {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.btn-simple:hover {
    background: #0056b3;
}

/* ROW SPACING */
.row-gap {
    margin-top: 20px;
}
</style>

</head>
<body>

<!-- HEADER -->
<div class="header">
    <h3>Dashboard Admin</h3>
    <p>Sistem Kasir Mini</p>

    <a href="barang.php" class="btn btn-primary btn-sm">Barang</a>
    <a href="transaksi.php" class="btn btn-success btn-sm">Transaksi</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

<!-- CONTENT -->
<div class="container container-box">

    <div class="row row-gap">

        <div class="col-md-4">
            <div class="card-box">
                <h5>📦 Barang</h5>
                <p>Kelola data barang</p>
                <a href="barang.php" class="btn-simple">Buka</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <h5>💰 Transaksi</h5>
                <p>Data penjualan</p>
                <a href="transaksi.php" class="btn-simple">Buka</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <h5>📊 Laporan</h5>
                <p>Lihat laporan sistem</p>
                <a href="#" class="btn-simple">Lihat</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>