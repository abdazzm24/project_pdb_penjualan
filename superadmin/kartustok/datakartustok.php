<?php
require_once 'kartustok.php';
$obj = new KartuStok();

$keyword = $_GET['search'] ?? '';

if (isset($_GET['search']) && $_GET['search'] !== '') {
    $result = $obj->search($_GET['search']);
} else {
    $result = $obj->getAll();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"> 
    <link rel="stylesheet" href="../../css/tabel.css">
    <style>
        .search-box {
            text-align: right;
            margin-bottom: 15px;
        }

        .search-box input {
            padding: 8px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: Poppins;
        }

        .search-box button {
            padding: 8px 14px;
            cursor: pointer;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-family: Poppins;
        }
        .table-container table th:nth-child(4),
        .table-container table td:nth-child(4) {
            font-weight: bold;
            text-align: right;
            color: #007bff; /* Warna biru */
        }
    </style>
</head>
<body>
<div class="container">

    <div class="sidebar">
        <div class="logo">
            <h2>Project PBD</h2>
        </div>
        <nav>
            <ul>
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="../datauser/datauserrole.php">Data User</a></li>
                <li><a href="../datasatuan/datasatuan.php">Data Satuan</a></li>
                <li><a href="../datavendor/datavendor.php">Data Vendor</a></li>
                <li><a href="../databarang/databarang.php">Data Barang</a></li>
                <li><a href="../marginpenjualan/datamargin.php">Margin Penjualan</a></li>
                <li><a href="../pengadaan/datapengadaan.php">Pengadaan</a></li>
                <li><a href="../penerimaan/datapenerimaan.php">Penerimaan</a></li>
                <li><a href="../penjualan/datapenjualan.php">Penjualan</a></li>
                <li class="active"><a href="../kartustok/datakartustok.php">Kartu Stok</a></li>
                <li><a href="../riwayat/datariwayat.php">Riwayat Stok</a></li>
            </ul>
        </nav>

        <div class="logout">
            <a href="../../logout.php">Logout</a>
        </div>
    </div>

    <main>
        <div class="header">
            <h1>Stok Barang</h1>
            <div class="search-box">
                <form action="" method="GET">
                    <input type="text" name="search" placeholder="Cari kartu stok..." value="<?= $keyword ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>


        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($result)): ?>
                        <?php foreach ($result as $row): ?>
                            <tr>
                                <td><?= $row['idbarang'] ?></td>
                                <td><?= $row['nama_barang'] ?></td>
                                <td><?= $row['nama_satuan'] ?></td>
                                <?php
                                    $stok = $row['stok_saat_ini'];
                                     $color = ($stok < 10) ? 'red' : '#007bff'; // Warna biru default Anda
                                ?>
                                <td style="color: <?= $color ?>;"><?= $stok ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">Data stok tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
