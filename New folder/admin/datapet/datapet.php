<?php
require_once 'pet.php';

$petobj = new Pet();
$result = $petobj->getAll(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <title>Data Pet</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-image: url(../../img/background.jpg);
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: white;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            background-color: rgba(6, 6, 6, 0.1);
            backdrop-filter: blur(15px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }
        .logo {
            display: flex;
            align-items: center;  /* sejajarkan logo dan teks */
            gap: 10px;  /* jarak kecil antara logo & teks */
        }
        .logo img {
            height: 50px;
            width: auto;
        }
        .logo h1 {
            font-size: 40px;
            margin: 0;
            color: black;
            font-weight: bold;
        }
        nav {
            display: flex;
            gap: 20px;
            margin-right: 50px;
        }
        nav a {
            text-decoration: none;
            color: gray;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            padding: 5px;
        }
        nav a:hover {
            color: #00c3ff;
        }
        main {
            padding-top: 100px;
            display: block;
            justify-content: left;
            gap: 10px;
            margin-top: 10px;
            margin-left: 30px;
        }
        .tambah {
            gap: 10px;
            background: rgba(22, 135, 247, 0.6);
            padding: 5px 10px;
            margin-bottom: 10px;
            border: none;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            border-radius: 5px;
        }
        .tambah a {
            text-decoration: none;
            font-weight: bold;
            display: flex;
            gap: 10px;
            color: white;
        }
        .tambah:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.05);
        }
        table {
            width: 95%;
            margin: 10px 0;
            border-collapse: collapse;
        }
        th {
            background: #000;
            color: #fff;
        }
        td {
            background: #fff;
            color: #000;
        }
        td a {
            color: #000;
        }
        .ratakanan {
            color: #000;
            float: right;
        }
        td a:hover {
            color: rgba(22, 135, 247, 0.6);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="../../img/unair.png" alt="LOGO UNAIR">
            <h1>Data Pet</h1>
        </div>
        <nav>
            <a href="../datamaster.php">Data Master</a>
        </nav>
    </header>
    <main>
        <button class="tambah">
            <a href="tambahdatapet.php">+ Data Pet</a>
        </button>
        <br>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Warna Tanda</th>
                <th>Jenis Kelamin</th>
                <th>Nama Ras</th>
                <th>Nama Pemilik</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($result as $row) { ?>
                <tr>
                    <td><?php echo $row['idpet']; ?></td>
                    <td><?php echo $row['nama_pet']; ?></td>
                    <td><?php echo $row['tanggal_lahir']; ?></td>
                    <td><?php echo $row['warna_tanda']; ?></td>
                    <td><?php echo $row['jenis_kelamin']; ?></td>
                    <td><?php echo $row['nama_ras']; ?></td>
                    <td><?php echo $row['nama_pemilik']; ?></td>
                    <td>
                        <a href="editdatapet.php?id=<?php echo $row['idpet']; ?>">Edit</a>
                        <br>
                        <a href="hapusdatapet.php?id=<?php echo $row['idpet']; ?>">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </main>
</body>
</html>

