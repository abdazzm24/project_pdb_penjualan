<?php
require_once 'role.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $iduser = intval($_POST['iduser'] ?? 0);
    $selectedRoles = $_POST['roles'] ?? [];

    $role = new Role();
    $result = $role->addRole($iduser, $selectedRoles);
    header('Location: manajemenrole.php');
    exit;
}

$iduser = intval($_GET['id'] ?? 0);

$roleobj = new Role();
$roles = $roleobj->getRoles();
$userRoles = $roleobj->getUserRoles($iduser);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Role</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-image: url(../../img/background.jpg);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.2); /* efek glass */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            width: 350px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            text-align: center;   /* semua teks di dalam kotak rata tengah */
        }
        .login-box h3 {
            margin-bottom: 20px;
            color: black;
            font-weight: 600;
        }
        .login-box label {
            display: block;
            text-align: left;
            gap: 10px;
            padding-top: 10px;
        }
        .login-box input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 30px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #4a90e2, #007aff);
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-box input[type="submit"]:hover {
            background: linear-gradient(90deg, #007aff, #4a90e2);
        }
        .error {
            color: red;
            margin-top: 20px;
            display: block;
            font-size: 14px;
            text-align: center;
            font-style: bold;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Tambah Role</h3>
        <form method="post">
            <!-- kirim iduser sebagai input hidden -->
            <input type="hidden" name="iduser" value="<?php echo $iduser; ?>" />
            <label>Pilih Role</label>
            <?php foreach ($roles as $role) {
                $checked = in_array($role['idrole'], $userRoles) ? 'checked' : '';
            ?>
                <label>
                    <input type="checkbox" name="roles[]" value="<?php echo $role['idrole']; ?>" <?php echo $checked; ?>>
                    <?php echo htmlspecialchars($role['nama_role']); ?>
                </label>
            <?php } ?>
            <input type="submit" value="Simpan Perubahan">
        </form>       
    </div>
</body>
</html>

