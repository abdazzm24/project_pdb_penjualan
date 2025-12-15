<?php
// FILE: tambahmargin.php

require_once 'margin.php';
$margin = new Margin();

// Inisialisasi variabel
$error = null;
// Hilangkan $iduser = ''; karena kita tidak lagi mengambilnya dari form
// $iduser = ''; 

// Tetapkan ID User secara statis ke 1
$static_iduser = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari POST
    $persen = floatval($_POST['persen']);
    $status = intval($_POST['status_margin']);
    
    // Gunakan $static_iduser yang sudah ditetapkan
    $iduser_pembuat = $static_iduser; 

    // Tidak perlu validasi if ($iduser <= 0) karena nilainya sudah pasti 1

    // Panggil fungsi add dengan data input
    $result = $margin->add($persen, $status, $iduser_pembuat);

    if ($result['status']) {
        header('Location: datamargin.php');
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
    <title>Tambah Margin Penjualan</title>
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Tambah Margin Penjualan</h3>
        <form method="post">
            <?php if (isset($error)): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <input type="hidden" name="iduser_hidden" value="<?= $static_iduser ?>"> 

            <label>Persentase (%)</label>
            <input type="number" name="persen" step="0.01" min="0" placeholder="Masukkan persentase margin" required>

            <label>Status Margin</label>
            <select name="status_margin" required>
                <option value="1">Aktif</option>
                <option value="0" selected>Tidak Aktif</option>
            </select>

            <input type="submit" value="Tambah Margin">
        </form>

        <div class="back-link">
            <a href="datamargin.php">Kembali</a>
        </div>
    </div>
</body>
</html>