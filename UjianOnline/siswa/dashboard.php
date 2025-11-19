<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

$siswa_id = $_SESSION['user']['id'];
$nama = $_SESSION['user']['nama'];



date_default_timezone_set('Asia/Jakarta');
$now = date('Y-m-d H:i:s');
$kelas = $_SESSION['user']['kelas'] ?? '';

$query = "SELECT *, 
                 TIMESTAMP(CONCAT(tanggal_ujian, ' ', waktu_mulai)) AS mulai, 
                 ADDTIME(CONCAT(tanggal_ujian, ' ', waktu_mulai), SEC_TO_TIME(durasi * 60)) AS selesai 
          FROM ujian 
          WHERE status = 'aktif' 
            AND kelas = '$kelas' 
          HAVING '$now' BETWEEN mulai AND selesai";

$result = mysqli_query($conn, $query);
$ujian_aktif = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="dashboard-siswa.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container2">
    <header>
      <h2><i class="fas fa-user-graduate"></i> Dashboard Siswa</h2>
      <p>Selamat datang, <strong><?= $nama ?></strong></p>
    </header>

    <div class="grid-dashboard">
      <div class="card info">
        <h3><i class="fas fa-id-card"></i> Profil Anda</h3>
        <ul>
          <li><strong>Nama:</strong> <?= $nama ?></li>
          <li><strong>Kelas:</strong> <?= $_SESSION['user']['kelas'] ?? '-' ?></li>
          <li><strong>Level:</strong> <?= $_SESSION['user']['level'] ?></li>
        </ul>
      </div>

      <div class="card ujian">
        <h3><i class="fas fa-list"></i> Ujian Tersedia</h3>
        <p>Silakan klik untuk melihat dan mengerjakan ujian yang tersedia sesuai kelas Anda.</p>
        <a href="ujian.php" class="btn-ujian">
          <i class="fas fa-play-circle"></i> Mulai Ujian
        </a>
      </div>

      <div class="card logout">
        <h3><i class="fas fa-sign-out-alt"></i> Keluar</h3>
        <p>Pastikan Anda telah menyelesaikan semua ujian sebelum keluar.</p>
        <a href="../logout.php" class="btn-logout">
          <i class="fas fa-sign-out"></i> Logout
        </a>
      </div>
    </div>
  </div>
</body>
</html>
