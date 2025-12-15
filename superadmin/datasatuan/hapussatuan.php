<?php
require_once 'satuan.php';
$satuan = new Satuan();
$id = intval($_GET['id'] ?? 0);
$data = $satuan->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['idsatuan']);
    if ($satuan->delete($id)) {
        header('Location: datasatuan.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Satuan</title>
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus satuan ini?</h3>
        <form method="post">
            <input type="hidden" name="idsatuan" value="<?= $id ?>">
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="datasatuan.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>
