<?php
require_once 'penjualan.php';

$penjualan = new Penjualan();

$idpenjualan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($idpenjualan <= 0) {
    die("ID Penjualan tidak valid.");
}

$headerPenjualan = $penjualan->getPenjualanById($idpenjualan);

if (!$headerPenjualan) {
    die("Data Penjualan tidak ditemukan.");
}

$detailBarang = $penjualan->getDetailPenjualan($idpenjualan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan</title>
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
            <h1>Detail Data Penjualan</h1>
            <a href="datapenjualan.php" class="btn-add">← Kembali</a>
        </div>

        <div class="card">
            <table>
                <tr><th>ID Penjualan</th><td><?= htmlspecialchars($headerPenjualan['idpenjualan']); ?></td></tr>
                <tr><th>Tanggal Jual</th><td><?= htmlspecialchars($headerPenjualan['tanggal_penjualan']); ?></td></tr>
                <tr><th>Petugas</th><td><?= htmlspecialchars($headerPenjualan['petugas_penjualan']); ?></td></tr>
                <tr><th>Margin Penjualan</th><td><?= htmlspecialchars($headerPenjualan['margin_penjualan']); ?>%</td></tr>
                <tr><th>Subtotal</th><td>Rp <?= number_format($headerPenjualan['subtotal_nilai'] ?? 0, 0, ',', '.'); ?></td></tr>
                <tr><th>PPN (10%)</th><td>Rp <?= number_format($headerPenjualan['ppn'] ?? 0, 0, ',', '.'); ?></td></tr>
                <tr><th>Total Nilai</th><td><b>Rp <?= number_format($headerPenjualan['total_nilai'] ?? 0, 0, ',', '.'); ?></b></td></tr>
            </table>
        </div>

        <h2 style="margin-top: 30px;">Detail Barang Terjual</h2>

        <?php foreach($detailBarang as $d): ?>
        <div class="card">
            <table>
                <tr><th>Nama Barang</th><td><?= $d['nama_barang']; ?></td></tr>
                <tr><th>Satuan</th><td><?= $d['nama_satuan']; ?></td></tr>
                <tr><th>Jumlah</th><td><?= $d['jumlah']; ?></td></tr>
                <tr><th>Harga Satuan</th><td>Rp <?= number_format($d['harga_satuan'],0,',','.'); ?></td></tr>
                <tr><th>Subtotal</th><td><b>Rp <?= number_format($d['subtotal'],0,',','.'); ?></b></td></tr>
            </table>
        </div>
        <?php endforeach; ?>
    </main>
</div>
</body>
</html>
