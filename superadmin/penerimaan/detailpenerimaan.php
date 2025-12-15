<?php
require_once 'penerimaan.php';

$penerimaan = new Penerimaan();

// Ambil ID dari URL
$idpenerimaan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($idpenerimaan <= 0) {
    die("ID Penerimaan tidak valid.");
}

// Ambil data header penerimaan
$headerPenerimaan = $penerimaan->getPenerimaanById($idpenerimaan);

if (!$headerPenerimaan) {
    die("Data Penerimaan tidak ditemukan.");
}

// Ambil detail barang penerimaan
$detailBarang = $penerimaan->getDetailPenerimaan($idpenerimaan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penerimaan #<?= $idpenerimaan ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/tabel.css"> <style>
        /* Styling tambahan untuk detail */
        .detail-card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-left: 5px solid #007bff;
        }
        .detail-card p {
            margin: 5px 0;
        }
        .detail-card h3 {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: white;
        }
        .status-badge.on-progress { background-color: orange; }
        .status-badge.selesai { background-color: green; }
        .status-badge.lainnya { background-color: gray; }
        .action-buttons {
            margin-top: 20px;
        }
    </style>

    <script>
        function konfirmasiHapus(id) {
            if (confirm("Anda yakin ingin menghapus data Penerimaan ID " + id + "? Semua detail akan ikut terhapus.")) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</head>
<body>
<div class="container">

    <!-- Sidebar sama seperti pengadaan -->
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
                <li class="active"><a href="../penerimaan/datapenerimaan.php">Penerimaan</a></li>
                <li><a href="../penjualan/datapenjualan.php">Penjualan</a></li>
                <li><a href="../kartustok/datakartustok.php">Kartu Stok</a></li>
                <li><a href="../riwayat/datariwayat.php">Riwayat Stok</a></li>
            </ul>
        </nav>
        <div class="logout">
            <a href="../../logout.php">Logout</a>
        </div>
    </div>

    <main> <div class="header">
            <h1>Detail Data Penerimaan #<?= $idpenerimaan ?></h1>
            <a href="datapenerimaan.php" class="btn-add">← Kembali</a>
        </div>

        <div class="card">
            <table>
                <tr><th>ID Penerimaan</th><td><?= htmlspecialchars($headerPenerimaan['idpenerimaan']); ?></td></tr>
                <tr><th>Pengadaan Asal</th><td><?= htmlspecialchars($headerPenerimaan['nama_vendor']); ?></td></tr>
                <tr><th>Tanggal Terima</th><td><?= htmlspecialchars($headerPenerimaan['tanggal_penerimaan']); ?></td></tr>
                <tr><th>Petugas Penerima</th><td><?= htmlspecialchars($headerPenerimaan['petugas_penerimaan']); ?></td></tr>
                <tr><th>Subtotal</th><td>Rp <?= number_format($headerPenerimaan['subtotal_terima'] ?? 0, 0, ',', '.'); ?></td></tr>
                <tr><th>Total Nilai</th><td><b>Rp <?= number_format($headerPenerimaan['total_nilai'] ?? 0, 0, ',', '.'); ?></b></td></tr>
                <tr><th>Status</th>
                    <td>
                        <?php 
                            $statusText = htmlspecialchars($headerPenerimaan['status_penerimaan'] ?? 'Belum Ditetapkan');
                            $statusLower = strtolower($statusText);

                            if ($statusLower == "on progress") {
                                $statusClass = "on-progress";
                            } elseif ($statusLower == "selesai") {
                                $statusClass = "selesai";
                            } else {
                                $statusClass = "lainnya";
                            }
                        ?>
                        <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                    </td>
                </tr>
            </table>
        </div>

        <h2 style="margin-top: 30px;">Detail Barang Diterima</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Jml. Terima</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; $grandTotal = 0; ?>
                    <?php foreach ($detailBarang as $d): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                            <td><?= htmlspecialchars($d['nama_satuan']); ?></td>
                            <td><?= number_format($d['jumlah_terima'], 0, ',', '.'); ?></td>
                            <td><?= 'Rp ' . number_format($d['harga_satuan_terima'], 0, ',', '.'); ?></td>
                            <td><?= 'Rp ' . number_format($d['sub_total_terima'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php $grandTotal += $d['sub_total_terima']; ?>
                    <?php endforeach; ?>
                    
                    <?php if (empty($detailBarang)): ?>
                        <tr><td colspan="6" style="text-align: center;">Tidak ada detail barang untuk penerimaan ini.</td></tr>
                    <?php endif; ?>

                    <tr>
                        <td colspan="5" style="text-align: right; font-weight: bold;">TOTAL NILAI PENERIMAAN:</td>
                        <td style="font-weight: bold;"><?= 'Rp ' . number_format($grandTotal, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
    </main>
</div>

</body>
</html>