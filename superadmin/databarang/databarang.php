<?php
require_once 'barang.php';
$barangObj = new Barang();

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

switch ($filter) {
    case 'aktif':
        $result = $barangObj->getAktif();
        break;
    default:
        $result = $barangObj->getAll();
        break;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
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
                <li class="active"><a href="../databarang/databarang.php">Data Barang</a></li>
                <li><a href="../marginpenjualan/datamargin.php">Margin Penjualan</a></li>
                <li><a href="../pengadaan/datapengadaan.php">Pengadaan</a></li>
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
            <h1>Data Barang</h1>
            <div class="header-actions">
                <form method="get" class="filter-form">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="">Semua Data</option>
                        <option value="aktif" <?= (isset($_GET['filter']) && $_GET['filter'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                    </select>
                </form>
                <a href="tambahbarang.php" class="btn-add">+ Tambah Barang</a>
            </div>
        </div>


        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $row): ?>
                        <tr>
                            <td><?= $row['idbarang'] ?></td>
                            <td><?= $row['nama_barang'] ?></td>
                            <td><?= $row['jenis_barang'] ?></td>
                            <td><?= $row['nama_satuan'] ?></td>
                            <td>Rp<?= number_format($row['harga_pokok'] ?? 0, 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($row['harga_jual_dihitung'] ?? 0, 0,',', '.') ?></td>
                            <td><?= $row['status_barang'] ?></td>
                            <td>
                                <a class="btn-action edit" href="editbarang.php?id=<?= $row['idbarang'] ?>">Edit</a>
                                <a class="btn-action delete" href="hapusbarang.php?id=<?= $row['idbarang'] ?>">Hapus</a>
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
