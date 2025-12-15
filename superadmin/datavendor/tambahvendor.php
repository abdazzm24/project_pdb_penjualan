<?php
require_once 'vendor.php';
$vendor = new Vendor();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_vendor   = $_POST['nama_vendor'];
    $badan_hukum   = $_POST['badan_hukum'];
    $status_vendor = $_POST['status_vendor'];

    $result = $vendor->add($nama_vendor, $badan_hukum, $status_vendor);

    if ($result['status']) {
        header('Location: datavendor.php');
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
    <title>Tambah Vendor</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Tambah Vendor Baru</h3>
        <form method="post">
            <input type="text" name="nama_vendor" placeholder="Nama Vendor" required>

            <select name="badan_hukum" required>
                <option value="" disabled selected>Pilih Badan Hukum</option>
                <option value="P">PT</option>
                <option value="C">CV</option>
            </select>

            <select name="status_vendor" required>
                <option value="A">Aktif</option>
                <option value="T">Tidak Aktif</option>
            </select>

            <input type="submit" value="Tambah">
        </form>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <div class="back-link">
            <a href="datavendor.php">Kembali</a>
        </div>
    </div>
</body>
</html>
