<?php
// FILE: datamargin.php
session_start(); // Diperlukan untuk mengambil pesan dari sesi
require_once 'margin.php';
$marginObj = new Margin();

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

switch ($filter) {
    case 'aktif':
        $result = $marginObj->getAktif();
        break;
    default:
        $result = $marginObj->getAll();
        break;
}

// Ambil pesan dari sesi dan hapus
$message = $_SESSION['message'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['message']);
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Margin Penjualan</title>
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
                <li class="active"><a href="../marginpenjualan/datamargin.php">Margin Penjualan</a></li>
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
            <h1>Tabel Margin Penjualan</h1>
            <div class="header-actions">
                <form method="get" class="filter-form">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="">Semua Data</option>
                        <option value="aktif" <?= (isset($_GET['filter']) && $_GET['filter'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                    </select>
                </form>
                <a href="tambahmargin.php" class="btn-add">+ Tambah Margin</a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <p class="success-message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error-message"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Margin</th>
                        <th>Persentase (%)</th>
                        <th>Status</th>
                        <th>Pengguna Terakhir</th> 
                        <th>Dibuat Pada</th>
                        <th>Terakhir Diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $row): ?>
                        <tr>
                            <td><?= $row['idmargin_penjualan'] ?></td>
                            <td><?= $row['persen'] ?></td>
                            <td><?= $row['status_margin'] ?></td>
                            <td><?= $row['dibuat_oleh'] ?? 'N/A' ?></td> 
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['update_at'] ?></td>
                            <td>
                                <div class="btn-container">
    
                                    <?php if ($row['status_margin'] !== 'Aktif'): ?>
                                        <a href="aktifkanmargin.php?id=<?= $row['idmargin_penjualan'] ?>" class="btn-action edit" 
                                        onclick="return confirm('Anda yakin ingin mengaktifkan margin ini? Margin lain akan dinonaktifkan.');">
                                            Aktifkan
                                        </a>
                                    <?php else: ?>
                                        <a href="#" class="btn-action status-active" style="pointer-events: none; cursor: default;">
                                            Aktif
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="hapusmargin.php?id=<?= $row['idmargin_penjualan'] ?>" class="btn-action delete"
                                    onclick="return confirm('Anda yakin ingin menghapus margin ini?');">
                                        Hapus
                                    </a>
                                </div>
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