<?php
require_once 'user.php';
$user = new User();

$roles = [];
$conn = $user->getConnection();
$result = $conn->query("SELECT idrole, nama_role FROM role");
if ($result && $result->num_rows > 0) {
    $roles = $result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $idrole     = $_POST['idrole'];

    $result = $user->add($username, $password, $idrole);

    if ($result['status']) {
        header('Location: datauserrole.php');
        exit;
    } else {
        $_SESSION['flash_msg'] = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"> 
    <link rel="stylesheet" href="../../css/input.css">
</head>
<body>
    <div class="login-box">
        <h3>Tambah User Baru</h3>
        <form method="post">
            <input type="text" name="username" placeholder="username" required>
            <input type="password" name="password" placeholder="password" required>
            <select name="idrole" required>
                <option value="" disabled selected>Pilih Role</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['idrole'] ?>">
                        <?= htmlspecialchars($role['nama_role']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Tambah">
        </form>

            <?php if (isset($_SESSION['flash_msg'])): ?>
                <p class="error">
                    <?php 
                        echo $_SESSION['flash_msg']; 
                        unset($_SESSION['flash_msg']); 
                    ?>
                </p>
            <?php endif; ?> 

        <div class="back-link">
            <a href="datauserrole.php">Kembali</a>
        </div>    
    </div>
</body>
</html>