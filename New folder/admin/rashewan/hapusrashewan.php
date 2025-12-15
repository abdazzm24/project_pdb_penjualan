<?php
require_once 'ras.php';
$rasobj = new Ras();
$idras = intval($_GET['id']);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idras = intval($_POST['idras_hewan']);

    if ($rasobj->delete($idras)) {
        header('Location: rashewan.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Ras Hewan</title>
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
        .confirm {
            width: 50%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #4a90e2, #007aff);
            color: white;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }
        .confirm:hover {
            background: linear-gradient(90deg, #007aff, #4a90e2);
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Apakah yakin ingin menghapus ras hewan ini?</h3>
        <form method="post">
            <!-- kirim iduser sebagai input hidden -->
            <input type="hidden" name="idras_hewan" value="<?php echo $idras; ?>">
            <input type="submit" class="confirm" value="Yakin">
        </form>
        <a href="rashewan.php" class="confirm" >Tidak</a>
    </div>
</body>
</html>

