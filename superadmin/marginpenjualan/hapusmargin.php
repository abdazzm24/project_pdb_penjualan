<?php
session_start();
require_once 'margin.php';
$margin = new Margin();

$iduser = $_SESSION['user']['id'] ?? null;
$idmargin = intval($_GET['id'] ?? 0);
$data = $margin->getById($idmargin);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idmargin = intval($_POST['idmargin_penjualan']);
    if ($margin->delete($idmargin)) {
        header('Location: datamargin.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Margin</title>
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus data margin ini?</h3>
        <form method="post">
            <input type="hidden" name="idmargin_penjualan" value="<?= $idmargin ?>">
            <input type="hidden" name="iduser" value="<?= htmlspecialchars($iduser) ?>">
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="datamargin.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>
