<?php
require_once 'barang.php';
require_once '../datasatuan/satuan.php';

$barang = new Barang();
$satuan = new Satuan();

$id = intval($_GET['id'] ?? 0);
$data = $barang->getById($id);
$satuans = $satuan->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idbarang = $_POST['idbarang'];
    $jenis = $_POST['jenis'];
    $nama = $_POST['nama'];
    $idsatuan = $_POST['idsatuan'];
    $status_barang = $_POST['status_barang'];
    $harga = $_POST['harga'];

    if ($barang->update($idbarang, $jenis, $nama, $idsatuan, $status_barang, $harga)) {
        header('Location: databarang.php');
        exit;
    } else {
        $error = "Gagal memperbarui data barang.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
<div class="login-box">
    <h3>Edit Barang</h3>
    <form method="post">
        <input type="hidden" name="idbarang" value="<?= $data['idbarang'] ?>">

        <select name="jenis" required>
            <option value="A" <?= $data['jenis_barang'] == 'Bahan Baku' ? 'selected' : '' ?>>Bahan Baku</option>
            <option value="B" <?= $data['jenis_barang'] == 'Barang Jadi' ? 'selected' : '' ?>>Barang Jadi</option>
        </select>

        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_barang']) ?>" required>

        <select name="idsatuan" required>
            <?php foreach ($satuans as $s): ?>
                <option value="<?= $s['idsatuan'] ?>" <?= $s['nama_satuan'] == $data['nama_satuan'] ? 'selected' : '' ?>>
                    <?= $s['nama_satuan'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="status_barang" required>
            <option value="1" <?= $data['status_barang'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= $data['status_barang'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>

        <input type="number" name="harga" value="<?= $data['harga'] ?>" required>

        <input type="submit" value="Simpan Perubahan">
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
