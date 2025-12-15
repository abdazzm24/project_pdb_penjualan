<?php
require_once 'barang.php';
$barang = new Barang();
$id = intval($_GET['id'] ?? 0);
$data = $barang->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['idbarang']);
    if ($barang->delete($id)) {
        header('Location: databarang.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Barang</title>
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus barang ini?</h3>
        <form method="post">
            <input type="hidden" name="idbarang" value="<?= $id ?>">
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="databarang.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>
