<?php
require_once 'user.php';
$user = new User();
$iduser = intval($_GET['id'] ?? 0);
$data = $user->getById($iduser);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $iduser = intval($_POST['iduser']);
    if ($user->delete($iduser)) {
        header('Location: datauserrole.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus User</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <link rel="stylesheet" href="../../css/hapus.css">
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus akun ini?</h3>
        <form method="post">
            <!-- kirim iduser sebagai input hidden -->
            <input type="hidden" name="iduser" value="<?= $iduser ?>">
            <div class="button-group">
                <input type="submit" class="btn-red" value="Yakin">
                <a href="datauserrole.php" class="btn-green">Tidak</a>
            </div>
        </form>
    </div>
</body>
</html>

