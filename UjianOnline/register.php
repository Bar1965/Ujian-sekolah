<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi Akun - Ujian Online</title>
  <link rel="stylesheet" href="style/lo.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
      <a href="login.php">Login</a>
    </nav>
  </div>
</header>

<section class="form-section">
  <div class="form-container">
    <h2><i class="fas fa-user-plus"></i> Registrasi Akun</h2>
    <?php if (isset($_SESSION['error'])): ?>
      <p class="alert"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
    <form action="proses-register.php" method="POST">
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
      
      <select name="tingkatan" id="" >
        <option value="">-- Tingkatan --</option>
        <option value="X">X</option>
        <option value="XI">XI</option>
        <option value="XII">XII</option>
      </select>

      <select name="kelas" id="" >
        <option value="">-- Kelas Anda --</option>
        <option value="X PPLG 1">X PPLG 1</option>
        <option value="X PPLG 2">X PPLG 2</option>
        <option value="XI PPLG 1">XI PPLG 1</option>
        <option value="XI PPLG 2">XI PPLG 2</option>
        <option value="XII PPLG 1">XII PPLG 1</option>
        <option value="XII PPLG 2">XII PPLG 2</option>
      </select>

      <select name="level" required>
        <option value="">-- Pilih Role --</option>
        <option value="siswa">Siswa</option>
        <option value="guru">Guru</option>
        <option value="admin">Admin</option>
      </select>

      <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
  </div>
</section>

</body>
</html>
