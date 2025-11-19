<?php
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

$id_guru = $_SESSION['user']['id'];

// Ambil semua mapel yang diampu guru
$mapel_query = mysqli_query($conn, "SELECT * FROM mapel WHERE id_guru = $id_guru");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Soal</title>
  <link rel="stylesheet" href="kelola-soal.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
  <h2><i class="fas fa-book-open"></i> Kelola Soal</h2>

  <?php while ($mapel = mysqli_fetch_assoc($mapel_query)): ?>
    <div class="mapel-box">
      <div class="mapel-header">
        <h3><i class="fas fa-folder-open"></i> <?= htmlspecialchars($mapel['nama_mapel']) ?></h3>
        <a href="tambah-soal.php?mapel_id=<?= $mapel['id_mapel'] ?>" class="btn-add">
          <i class="fas fa-plus"></i> Tambah Soal
        </a>
      </div>

      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Pertanyaan</th>
            <th>Tingkatan</th>
            <th>Pilihan A</th>
            <th>Pilihan B</th>
            <th>Pilihan C</th>
            <th>Pilihan D</th>
            <th>Kunci</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $id_mapel = $mapel['id_mapel'];
          $soal_query = mysqli_query($conn, "SELECT * FROM soal WHERE id_mapel = $id_mapel");
          $no = 1;
          while ($soal = mysqli_fetch_assoc($soal_query)):
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($soal['soal']) ?></td>
            <td><?= $soal['tingkatan'] ?></td>
            <td><?= $soal['pilihan_a'] ?></td>
            <td><?= $soal['pilihan_b'] ?></td>
            <td><?= $soal['pilihan_c'] ?></td>
            <td><?= $soal['pilihan_d'] ?></td>
            <td><?= strtoupper($soal['jawaban']) ?></td>
            <td>
              <a href="edit-soal.php?id=<?= $soal['id_soal'] ?>" class="edit"><i class="fas fa-edit"></i></a>
              <a href="hapus-soal.php?id=<?= $soal['id_soal'] ?>" class="hapus" onclick="return confirm('Yakin ingin hapus?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endwhile; ?>

</div>

</body>
</html>
