<?php
require_once 'pengadaan.php';
$pengadaan = new Pengadaan();

// ambil filter dari URL (default: all)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// ambil data sesuai filter
switch ($filter) {
    case 'Pending':
        $result = $pengadaan->getPending();
        break;
    case 'On Progress':
        $result = $pengadaan->getOnprogress();
        break;
    case 'Selesai':
        $result = $pengadaan->getSelesai();
        break;
    default:
        $result = $pengadaan->getAll();
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengadaan</title>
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
            <h1>Daftar Pengadaan</h1>
            <div class="header-actions">
                <form method="get" class="filter-form">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="">Semua Data</option>
                        <option value="Pending" <?= (isset($_GET['filter']) && $_GET['filter'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="On Progress" <?= (isset($_GET['filter']) && $_GET['filter'] == 'On Progress') ? 'selected' : '' ?>>On Progress</option>
                        <option value="Selesai" <?= (isset($_GET['filter']) && $_GET['filter'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </form>
                <a href="input.php" class="btn-add">+ Tambah Pengadaan</a>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th>Subtotal</th>
                    <th>PPN</th>
                    <th>Total</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($result as $row): ?>
                    <tr>
                        <td><?= date('Y-m-d', strtotime($row['tanggal_pengadaan'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
                        <td><?= number_format($row['subtotal_nilai']) ?></td>
                        <td><?= number_format($row['ppn']) ?></td>
                        <td><?= number_format($row['total_nilai']) ?></td>
                        <td><?= htmlspecialchars($row['petugas_pengadaan']) ?></td>
                        <td>
                            <?php 
                                $status = strtolower($row['status_pengadaan']);

                                if ($status == 'pending') {
                                    echo '<span style="color: orange; font-weight: bold;">Pending</span>';
                                } elseif ($status == 'on progress') {
                                    echo '<span style="color: red; font-weight: bold;">On Progress</span>';
                                } else {
                                    echo '<span style="color: green; font-weight: bold;">Selesai</span>';
                                }
                            ?>
                        </td>
                        <td><a href="detailpengadaan.php?id=<?= $row['idpengadaan'] ?>" class="btn-detail">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
