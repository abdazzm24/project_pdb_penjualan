<?php
require_once 'vendor.php';
$vendor = new Vendor();
$id = intval($_GET['id'] ?? 0);
$data = $vendor->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['idvendor']);
    if ($vendor->delete($id)) {
        header('Location: datavendor.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Vendor</title>
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus vendor ini?</h3>
        <form method="post">
            <input type="hidden" name="idvendor" value="<?= $id ?>">
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="datavendor.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>
