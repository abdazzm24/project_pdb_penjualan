<?php
require_once 'vendor.php';
$vendor = new Vendor();
$id = intval($_GET['id'] ?? 0);
$data = $vendor->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idvendor      = intval($_POST['idvendor']);
    $nama_vendor   = $_POST['nama_vendor'];
    $badan_hukum   = $_POST['badan_hukum'];
    $status_vendor = $_POST['status_vendor'];

    if ($vendor->update($idvendor, $nama_vendor, $badan_hukum, $status_vendor)) {
        header('Location: datavendor.php');
        exit;
    } else {
        $error = "Gagal mengupdate data vendor!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vendor</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Edit Vendor</h3>
        <form method="post">
            <input type="hidden" name="idvendor" value="<?= htmlspecialchars($data['idvendor']) ?>">
            <label>Nama Vendor</label>
            <input type="text" name="nama_vendor" value="<?= htmlspecialchars($data['nama_vendor']) ?>" required>

            <label>Badan Hukum</label>
            <select name="badan_hukum" required>
                <option value="P" <?= ($data['badan_hukum'] == 'PT') ? 'selected' : '' ?>>PT</option>
                <option value="C" <?= ($data['badan_hukum'] == 'CV') ? 'selected' : '' ?>>CV</option>
            </select>

            <label>Status Vendor</label>
            <select name="status_vendor" required>
                <option value="A" <?= ($data['status_vendor'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                <option value="T" <?= ($data['status_vendor'] == 'Tidak Aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>

            <input type="submit" value="Simpan Perubahan">
        </form>
        <div class="back-link">
            <a href="datavendor.php">Kembali</a>
        </div>
    </div>
</body>
</html>
