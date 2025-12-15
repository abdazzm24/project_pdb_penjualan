<?php
require_once 'penerimaan.php';
$penerimaan = new Penerimaan();

// ambil filter dari URL (default: all)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// ambil data sesuai filter
switch ($filter) {
    case 'On Progress':
        $result = $penerimaan->getOnprogress();
        break;
    case 'Selesai':
        $result = $penerimaan->getSelesai();
        break;
    default:
        $result = $penerimaan->getAll();
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penerimaan</title>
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

    <main>
        <div class="header">
            <h1>Daftar Penerimaan</h1>
            <div class="header-actions">
                <form method="get" class="filter-form">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="">Semua Data</option>
                        <option value="On Progress" <?= (isset($_GET['filter']) && $_GET['filter'] == 'On Progress') ? 'selected' : '' ?>>On Progress</option>
                        <option value="Selesai" <?= (isset($_GET['filter']) && $_GET['filter'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </form>
                <a href="input.php" class="btn-add">+ Tambah Penerimaan</a>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Penerimaan</th>
                        <th>ID Pengadaan</th>
                        <th>Nama Vendor</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Petugas Penerimaan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($result as $row): ?>

                    <?php
                        if ($filter != "all" && $row['status_penerimaan'] != $filter) continue;

                        $status = strtolower($row['status_penerimaan']);
                        if ($status == "on progress") {
                            $statusColor = "orange";
                        } elseif ($status == "selesai") {
                            $statusColor = "green";
                        } else {
                            $statusColor = "gray";
                        }
                    ?>

                    <tr>
                        <td><?= $row['tanggal_penerimaan'] ?></td>
                        <td><?= $row['idpengadaan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
                        <td><?= $row['tanggal_pengadaan'] ?></td>
                        <td><?= htmlspecialchars($row['petugas_penerimaan']) ?></td>

                        <td style="font-weight: bold; color: <?= $statusColor ?>;">
                            <?= $row['status_penerimaan'] ?>
                        </td>

                        <td>
                            <a href="detailpenerimaan.php?id=<?= $row['idpenerimaan'] ?>" class="btn-detail">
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
