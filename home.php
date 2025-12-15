<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-image: url(img/background.jpg);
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
            padding-top: 150px;
            display: grid;
            justify-content: center;
            text-align: center;
            gap: 20px;
        }
        .menu-box {
            background: rgba(22, 135, 247, 0.6);
            padding: 10px 100px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            display: grid;
            gap: 20px;
        }
        .menu-box a {
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            color: white;
            display: block;
        }
        .menu-box:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.05);  /* menambah kotak sedikit */
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="img/unair.png" alt="LOGO UNAIR">
            <h1>Home</h1>
        </div>
        <nav>
            <!-- <a href="dashboard.php">Home</a> -->
        </nav>
    </header>
    <main>
        <div class="menu-box">
            <a href="role/arole.php">Role</a>
        </div>
        <div class="menu-box">
            <a href="user/auser.php">User</a>
        </div>
        <div class="menu-box">
            <a href="satuan/asatuan.php">Satuan</a>
        </div>
        <div class="menu-box">
            <a href="vendor/avendor.php">Vendor</a>
        </div>
        <div class="menu-box">
            <a href="barang/abarang.php">Barang</a>
        </div>
        <div class="menu-box">
            <a href="marginpenjualan/amargin.php">Margin Penjualan</a>
        </div>
        <div class="menu-box">
            <a href="pengadaan/apengadaan.php">Pengadaan</a>
        </div>
        <div class="menu-box">
            <a href="penerimaan/apenerimaan.php">Penerimaan</a>
        </div>
        <div class="menu-box">
            <a href="penerimaan/apenerimaan.php">Penjualan</a>
        </div>
        <div class="menu-box">
            <a href="penerimaan/apenerimaan.php">Kartu Stok</a>
        </div>
        <div class="menu-box">
            <a href="penerimaan/apenerimaan.php">Retur</a>
        </div>
    </main>
</body>
</html>