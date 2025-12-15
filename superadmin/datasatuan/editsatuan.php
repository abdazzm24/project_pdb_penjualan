<?php
require_once 'satuan.php';
$satuan = new Satuan();
$id = intval($_GET['id'] ?? 0);
$data = $satuan->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id             = intval($_POST['idsatuan']);
    $nama_satuan    = $_POST['nama_satuan'];
    $status         = $_POST['status_satuan'];

    if ($satuan->update($id, $nama_satuan, $status)) {
        header('Location: datasatuan.php');
        exit;
    } else {
        $error = "Gagal mengupdate data satuan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Satuan</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Edit Satuan</h3>
        <form method="post">
            <input type="hidden" name="idsatuan" value="<?= htmlspecialchars($data['idsatuan']) ?>">
            <label>Nama Satuan</label>
            <input type="text" name="nama_satuan" value="<?= htmlspecialchars($data['nama_satuan']) ?>" required>
            <label>Status</label>
            <select name="status_satuan" required>
                <option value="1" <?= ($data['status_satuan'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($data['status_satuan'] == 'Tidak Aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
            <input type="submit" value="Simpan Perubahan">
        </form>
        <div class="back-link">
            <a href="datasatuan.php">Kembali</a>
        </div>
    </div>
</body>
</html>
