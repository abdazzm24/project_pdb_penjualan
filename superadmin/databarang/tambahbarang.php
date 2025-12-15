<?php
require_once 'barang.php';
require_once '../datasatuan/satuan.php';

$barang = new Barang();
$satuan = new Satuan();
$satuans = $satuan->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis = $_POST['jenis'];
    $nama = $_POST['nama'];
    $idsatuan = $_POST['idsatuan'];
    $status_barang = $_POST['status_barang'];
    $harga = $_POST['harga'];

    $result = $barang->add($jenis, $nama, $idsatuan, $status_barang, $harga);
    if ($result['status']) {
        header('Location: databarang.php');
        exit;
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
<div class="login-box">
    <h3>Tambah Barang</h3>
    <form method="post">
        <select name="jenis" required>
            <option value="" disabled selected>Pilih Jenis</option>
            <option value="A">Bahan Baku</option>
            <option value="B">Barang Jadi</option>
        </select>

        <input type="text" name="nama" placeholder="Nama Barang" required>

        <select name="idsatuan" required>
            <option value="" disabled selected>Pilih Satuan</option>
            <?php foreach ($satuans as $s): ?>
                <option value="<?= $s['idsatuan'] ?>"><?= $s['nama_satuan'] ?></option>
            <?php endforeach; ?>
        </select>

        <select name="status_barang" required>
            <option value="1">Aktif</option>
            <option value="0">Tidak Aktif</option>
        </select>

        <input type="number" name="harga" placeholder="Harga Barang" required>

        <input type="submit" value="Tambah Barang">
    </form>

    <?php if (isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <div class="back-link">
        <a href="databarang.php">Kembali</a>
    </div>
</div>
</body>
</html>
