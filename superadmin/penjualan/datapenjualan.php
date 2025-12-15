<?php
require_once 'penjualan.php';
$penjualan = new Penjualan();

$result = $penjualan->getAll(); // Tidak ada filter status di penjualan_vw Anda

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"> 
    <link rel="stylesheet" href="../../css/tabel.css">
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
                <li class="active"><a href="../penjualan/datapenjualan.php">Penjualan</a></li>
                <li><a href="../kartustok/datakartustok.php">Kartu Stok</a></li>
                <li><a href="../riwayat/datariwayat.php">Riwayat Stok</a></li>
            </ul>
        </nav>
        <div class="logout">
            <a href="../../logout.php">Logout</a>
        </div>
    </div>

    <main>
        <div class="header">
            <h1>Daftar Penjualan</h1>
            <div class="header-actions">
                <a href="input.php" class="btn-add">+ Tambah Penjualan</a>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Penjualan</th>
                        <th>Petugas</th>
                        <th>Subtotal</th>
                        <th>PPN (10%)</th>
                        <th>Total Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($result as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['idpenjualan']) ?></td>
                        <td><?= htmlspecialchars($p['tanggal_penjualan']) ?></td>
                        <td><?= htmlspecialchars($p['petugas_penjualan']) ?></td>
                        <td><?= htmlspecialchars(number_format($p['subtotal_nilai'], 0, ',', '.')) ?></td>
                        <td><?= htmlspecialchars(number_format($p['ppn'], 0, ',', '.')) ?></td>
                        <td><?= htmlspecialchars(number_format($p['total_nilai'], 0, ',', '.')) ?></td>
                        <td>
                            <a href="detailpenjualan.php?id=<?= $p['idpenjualan'] ?>" class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
