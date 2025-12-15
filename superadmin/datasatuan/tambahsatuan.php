<?php
require_once 'satuan.php';
$satuan = new Satuan();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_satuan    = $_POST['nama_satuan'];
    $status         = $_POST['status_satuan'];

    $result = $satuan->add($nama_satuan, $status);

    if ($result['status']) {
        header('Location: datasatuan.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Satuan</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Tambah Satuan</h3>
        <form method="post">
            <input type="text" name="nama_satuan" placeholder="Nama Satuan" required>
            <select name="status_satuan" required>
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>
            <input type="submit" value="Tambah">
        </form>
        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <div class="back-link">
            <a href="datasatuan.php">Kembali</a>
        </div>
    </div>
</body>
</html>
