<?php
session_start();
require_once 'pengadaan.php';

$pengadaan = new Pengadaan();

$iduser = $_SESSION['user']['id'] ?? null;

$idpengadaan = intval($_GET['id'] ?? 0);

$data = $pengadaan->getById($idpengadaan);
if (!$data) {
    die("Data pengadaan tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $idpengadaan = intval($_POST['idpengadaan']);

    $delete = $pengadaan->delete($idpengadaan);

    if ($delete['status'] === true) {
        header('Location: datapengadaan.php');
        exit;
    } else {
        echo "<script>alert('Gagal menghapus: " . $delete['message'] . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Pengadaan</title>
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus data pengadaan ini?</h3>

        <p><b>ID Pengadaan:</b> <?= htmlspecialchars($data['idpengadaan']) ?></p>
        <p><b>Total Nilai:</b> Rp <?= number_format($data['total_nilai'], 0, ',', '.') ?></p>

        <form method="post">
            <input type="hidden" name="idpengadaan" value="<?= $idpengadaan ?>">
            <input type="hidden" name="iduser" value="<?= htmlspecialchars($iduser) ?>">
            
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="datapengadaan.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>
