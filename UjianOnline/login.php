<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Ujian Online</title>
  <link rel="stylesheet" href="style/lo.css">
</head>
<body>

<header class="navbar">
  <div class="container">
    <div class="logo">
      <img src="aset/smkn2pdg.png" alt="Logo">
      <span>Ujian Online</span>
    </div>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="register.php">Registrasi</a>
    </nav>
  </div>
</header>

<section class="form-section">
  <div class="form-container">
    <h2>Login Akun</h2>
    <?php if (isset($_SESSION['error'])): ?>
      <p class="alert"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
    <form action="proses-login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn">Login</button>
    </form>
  </div>
</section>

</body>
</html>
