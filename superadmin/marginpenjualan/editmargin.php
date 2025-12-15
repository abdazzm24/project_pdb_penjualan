<?php
session_start();
require_once 'margin.php';
$margin = new Margin();

$iduser = $_SESSION['user']['id'] ?? null;

$id = intval($_GET['id'] ?? 0);
$data = $margin->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idmargin = intval($_POST['idmargin_penjualan']);
    $persen = floatval($_POST['persen']);
    $status = intval($_POST['status_margin']);

    if ($margin->update($idmargin, $persen, $status, $iduser)) {
        header('Location: datamargin.php');
        exit;
    } else {
        $error = "Gagal mengupdate data margin! (Pastikan ID User 1 ada di tabel users)"; // Tambah pesan panduan
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Margin Penjualan</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Edit Margin Penjualan</h3>
        <form method="post">            
            <input type="hidden" name="idmargin_penjualan" value="<?= htmlspecialchars($data['idmargin_penjualan']) ?>">
            <input type="hidden" name="iduser" value="<?= htmlspecialchars($iduser) ?>">

            <label>Persentase (%)</label>
            <input type="number" name="persen" step="0.01" value="<?= htmlspecialchars($data['persen']) ?>" required>

            <label>Status Margin</label>
            <select name="status_margin" required>
                <option value="1" <?= ($data['status_margin'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($data['status_margin'] == 'Tidak Aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>

            <input type="submit" value="Simpan Perubahan">
        </form>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <div class="back-link">
            <a href="datamargin.php">Kembali</a>
        </div>
    </div>
</body>
</html>
