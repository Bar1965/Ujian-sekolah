<?php
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "
  SELECT 
    hasil_ujian.*, 
    user.nama AS nama_siswa,
    mapel.nama_mapel,
    ujian.kelas
  FROM hasil_ujian
  JOIN user ON hasil_ujian.id_siswa = user.id
  JOIN ujian ON hasil_ujian.id_ujian = ujian.id
  JOIN mapel ON ujian.id_mapel = mapel.id_mapel
  WHERE mapel.id_mapel
  ORDER BY user.nama ASC, hasil_ujian.waktu_selesai DESC
");







$result = $query;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Hasil Ujian</title>
  <link rel="stylesheet" href="hasil-ujian.css">
</head>
<body>
  <div class="container">
    <h2>📊 Rekap Hasil Ujian</h2>
    <p>Total hasil ditemukan: <?= mysqli_num_rows($result) ?></p>

    <table border="1" cellpadding="10" cellspacing="0">
      <thead>
        <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Mapel</th>  
        <th>Kelas</th>  
        <th>Nilai</th>
        <th>Waktu Selesai</th>
        <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
  <?php 
  $no = 1;
  $current_siswa = "";
  $sub_no = 1; 
  while ($row = mysqli_fetch_assoc($result)): 
            
        if ($current_siswa != $row['nama_siswa']) {
            $current_siswa = $row['nama_siswa'];
            $sub_no = 1;
        }
  ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nama_siswa'] ?></td>
      <td><?= $row['nama_mapel'] ?></td>
      <td><?= $row['kelas'] ?></td>
      <td><?= $row['nilai'] ?></td>
      <td><?= date('d M Y H:i', strtotime($row['waktu_selesai'])) ?></td>
      <td>
        <a href="ulang-ujian.php?id=<?= $row['id_hasil'] ?>"> Ulang Ujian</a>
      </td>
    </tr>
  <?php endwhile; ?>
</tbody>

    </table>
  </div>
</body>
</html>
