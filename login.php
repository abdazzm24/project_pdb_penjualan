<?php
require_once './login_post.php'
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"> 
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
      <img src="img/bg-login.jpg" alt="Background" class="bg-image">

      <div class="text-overlay">
          <h1>Project PBD</h1>
          <p>Sistem penjualan modern yang membantu Anda mengelola produk, transaksi, dan stok dengan efisien.</p>
      </div>  

      <div class="login-box">
          <h2>Selamat Datang</h2>
          <p>Masuk untuk melanjutkan ke dashboard Anda.</p>

          <form method="POST">
              <label>Username</label>
              <input type="text" name="username" placeholder="Username" required>
              <label>Password</label>
              <input type="password" name="password" placeholder="Password" required>
              <input type="submit" value="Login">

              <?php if (isset($_SESSION['flash_msg'])): ?>
                <p class="error"><?= $_SESSION['flash_msg']; ?></p>
                <?php unset($_SESSION['flash_msg']); ?>
            <?php endif; ?>
            </form>
        </div>
     </div>
  </div>
</body>
</html>

