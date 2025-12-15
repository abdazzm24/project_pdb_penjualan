<?php
require_once 'pengadaan.php';

$pengadaan = new Pengadaan();

// Ambil ID pengadaan
$id = $_GET['id'] ?? 0;

$header = $pengadaan->getById($id);
$detail = $pengadaan->getDetail($id);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengadaan</title>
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
                <li class="active"><a href="../pengadaan/datapengadaan.php">Pengadaan</a></li>
                <li><a href="../penerimaan/datapenerimaan.php">Penerimaan</a></li>
                <li><a href="../penjualan/datapenjualan.php">Penjualan</a></li>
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
            <h1>Detail Data Pengadaan</h1>
            <a href="datapengadaan.php" class="btn-add">← Kembali</a>
        </div>

        <div class="card">
            <table>
                <tr><th>ID Pengadaan</th><td><?= $header['idpengadaan']; ?></td></tr>
                <tr><th>Tanggal</th><td><?= $header['tanggal_pengadaan']; ?></td></tr>
                <tr><th>Vendor</th><td><?= $header['nama_vendor']; ?></td></tr>
                <tr><th>Petugas</th><td><?= $header['petugas_pengadaan']; ?></td></tr>
                <tr><th>Status</th>
                    <td>
                        <?php if (strtolower($header['status_pengadaan']) == 'pending'): ?>
                            <span style="color: orange; font-weight: bold;">Pending</span>
                        <?php else: ?>
                            <span style="color: green; font-weight: bold;">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr><th>Subtotal</th><td>Rp <?= number_format($header['subtotal_nilai'],0,',','.'); ?></td></tr>
                <tr><th>PPN</th><td>Rp <?= number_format($header['ppn'],0,',','.'); ?></td></tr>
                <tr><th>Total</th><td><b>Rp <?= number_format($header['total_nilai'],0,',','.'); ?></b></td></tr>
            </table>
        </div>

        <h2 style="margin-top: 30px;">Detail Barang</h2>

        <?php foreach($detail as $d): ?>
        <div class="card">
            <table>
                <tr><th>Nama Barang</th><td><?= $d['nama_barang']; ?></td></tr>
                <tr><th>Satuan</th><td><?= $d['nama_satuan']; ?></td></tr>
                <tr><th>Jumlah</th><td><?= $d['jumlah_pengadaan']; ?></td></tr>
                <tr><th>Harga Satuan</th><td>Rp <?= number_format($d['harga_satuan'],0,',','.'); ?></td></tr>
                <tr><th>Subtotal</th><td><b>Rp <?= number_format($d['sub_total'],0,',','.'); ?></b></td></tr>
            </table>
        </div>
        <?php endforeach; ?>
        <div class="card-actions">
            <a href="editpengadaan.php?id=<?= $header['idpengadaan'] ?>" class="btn-card edit">Edit</a>
            <a href="hapuspengadaan.php?id=<?= $header['idpengadaan'] ?>" class="btn-card delete">Delete</a>
        </div>
    </main>
</div>
</body>
</html>
