<?php
require_once 'kategoriklinis.php';
$kategoriklinisobj = new KategoriKlinis();
$idkategoriklinis = intval($_GET['id'] ?? 0);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idkategoriklinis = intval($_POST['idkategori_klinis']);
    $namakategoriklinis = trim($_POST['nama_kategori_klinis']);
    $kategoriklinisobj->update($idkategoriklinis,$namakategoriklinis);
    header("Location: datakategoriklinis.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kategori Klinis</title>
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
            font-style: bold;
            text-align: left;
        }
        .login-box input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
            box-sizing: border-box;
            background: white;
        }
        .login-box input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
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
        .login-box h4 {
            display: block;
            width: 0%;
            padding: 0px;
            margin-top: 20px;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        .login-box h4 a {
            text-decoration: underline;
            font-weight: bold;
            color: black;
            display: flex;
        }
        .login-box h4 a:hover {
            color: rgba(22, 135, 247, 0.6);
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
        <h3>Edit Data Kategori Klinis</h3>
        <form method="post">
            <!-- kirim iduser sebagai input hidden -->
            <input type="hidden" name="idkategori_klinis" value="<?php echo $idkategoriklinis; ?>">
            <label>Ganti Nama</label>
            <input type="text" name="nama_kategori_klinis" placeholder="Nama Kategori" required>
            <input type="submit" value="Simpan Perubahan">
        </form>
        <h4><a href="datakategoriklinis.php">kembali</a></h4>
    </div>
</body>
</html>

