<?php
require_once 'user.php';

$user = new User();
$id = intval($_GET['id'] ?? 0);
$data = $user->getByid($id);

$conn = $user->getConnection();
$roles = [];
$result = $conn->query("SELECT idrole, nama_role FROM role");
if ($result && $result->num_rows > 0) {
    $roles = $result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $iduser   = intval($_POST['iduser']);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $idrole   = intval($_POST['idrole']);

    if ($user->update($iduser, $username, $passwordToUse, $idrole)) {
        header('Location: datauserrole.php');
        exit;
    } else {
        $error = "Gagal mengupdate data user!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Edit Data User</h3>
        <form method="post">
            <!-- kirim iduser sebagai input hidden -->
            <input type="hidden" name="iduser" value="<?= htmlspecialchars($data['iduser']) ?>">
            <label>Ganti Username</label>
            <input type="text" name="username" placeholder="username" required value="<?= htmlspecialchars($data['username']) ?>">
            <label>Ganti Password</label>
            <input type="password" name="password" placeholder="password" required>
            <label>Ganti Role</label>
            <select name="idrole" required>
                <option value="" disabled>Pilih Role</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['idrole'] ?>"
                        <?= (isset($data['nama_role']) && $role['nama_role'] == $data['nama_role']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['nama_role']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Simpan Perubahan">
        </form>
        <div class="back-link">
            <a href="datauserrole.php">Kembali</a>
        </div>
    </div>
</body>
</html>

