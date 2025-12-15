<?php
require_once 'kodetindakanterapi.php';
$kodeobj = new Kodetindakanterapi();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode  = trim($_POST['kode']);
    $deskripsi = trim($_POST['deskripsi_tindakan_terapi']);
    $idkategori = intval($_POST['idkategori']);
    $idklinis = intval($_POST['idkategori_klinis']);

    if ($$result = $kodeobj->create( $kode, $deskripsi, $idkategori, $idklinis)) {
        header("Location: datakodetindakanterapi.php");
        exit;
    } 
}

$kategorilist = $kodeobj->getKategori();
$klinislist = $kodeobj->getKlinis();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tindakan Terapi</title>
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
            display: block;
            justify-content: flex-end;
        }
        .login-box h3 {
            margin-bottom: 20px;
            color: black;
            font-weight: 600;
        }
        .login-box label {
            font-style: bold;
            text-align: left;
            padding: 10px;
            padding-bottom: 10px;
        }
        .login-box select {
            border-radius: 8px;
            padding: 5px;
            border: none;
            color: grey;
            margin: 10px 0;
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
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
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Tambah Tindakan Terapi</h3>
        <form method="post">
            <input type="text" name="kode" placeholder="Kode" required>
            <input type="text" name="deskripsi_tindakan_terapi" placeholder="Deskripsi Tindakan Terapi" required>
            <select name="idkategori" required>
                <option value="">Pilih Kategori</option>
                <?php foreach($kategorilist as $row) : ?>
                    <option value="<?php echo $row['idkategori']; ?>">
                        <?= $row['nama_kategori']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="idkategori_klinis" required>
                <option value="">Pilih Kategori Klinis</option>
                <?php foreach($klinislist as $row) : ?>
                    <option value="<?php echo $row['idkategori_klinis']; ?>">
                        <?= $row['nama_kategori_klinis']; ?>
                    </option>
                <?php endforeach; ?>
            <input type="submit" value="Tambah">
        </form> 
        <h4><a href="datakodetindakanterapi.php">kembali</a></h4>
    </div>
</body>
</html>