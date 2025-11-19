<?php
include '../db.php';

// Ambil data guru
$guru = mysqli_query($conn, "SELECT * FROM user WHERE level='guru'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Mapel</title>
  <link rel="stylesheet" href="insert-mapel.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<div class="container">
  <h2><i class="fas fa-book-medical"></i> Tambah Mata Pelajaran</h2>
  
  <form action="proses-insert-mapel.php" method="POST" class="form-card">
    <label><i class="fas fa-book"></i> Nama Mapel:</label>
    <input type="text" name="nama_mapel" required placeholder="Contoh: Matematika">

    <label><i class="fas fa-user-tie"></i> Pilih Guru Pengampu:</label>
    <select name="id_guru" required>
      <option value="">-- Pilih Guru --</option>
      <?php while($row = mysqli_fetch_assoc($guru)) { ?>
        <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
      <?php } ?>
    </select>

    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan</button>
  </form>
</div>

</body>
</html>
