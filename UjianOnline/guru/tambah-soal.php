<?php
include '../db.php';

// Ambil daftar mapel untuk dropdown
$mapel = mysqli_query($conn, "SELECT * FROM mapel");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Soal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 40px;
    }
    .container {
      max-width: 600px;
      background: white;
      padding: 25px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }
    input, select, textarea {
      width: 100%;
      margin-top: 5px;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    button {
      background-color: #9a742c;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease;
      font-size: 16px;
    }
    button:hover {
      transform: scale(1.05);
      background-color: #b48b3c;
    }
  </style>
</head>
<body>

<div class="container">
  <h2><i class="fas fa-plus-circle"></i> Tambah Soal</h2>
  <form action="proses-tambah-soal.php" method="POST">
    
    <label for="mapel">Mata Pelajaran:</label>
    <select name="id_mapel" required>
      <option value="">-- Pilih Mapel --</option>
      <?php while ($row = mysqli_fetch_assoc($mapel)) : ?>
        <option value="<?= $row['id_mapel'] ?>"><?= htmlspecialchars($row['nama_mapel']) ?></option>
      <?php endwhile; ?>
    </select>
    <select name="tingkatan" required>
        <option value="">-- Pilih Tingkatan --</option>
        <option value="X">X</option>
        <option value="XI">XI</option>
        <option value="XII">XII</option>
    </select>
    <label for="soal">Pertanyaan:</label>
    <textarea name="soal" rows="3" required></textarea>

    <label for="pilihan_a">Opsi A:</label>
    <input type="text" name="pilihan_a" required>

    <label for="pilihan_b">Opsi B:</label>
    <input type="text" name="pilihan_b" required>

    <label for="pilihan_c">Opsi C:</label>
    <input type="text" name="pilihan_c" required>

    <label for="pilihan_d">Opsi D:</label>
    <input type="text" name="pilihan_d" required>

    <label for="jawaban">Jawaban Benar (A/B/C/D):</label>
    <input type="text" name="jawaban" maxlength="1" required oninput="this.value = this.value.toUpperCase()">

    <button type="submit"><i class="fas fa-save"></i> Simpan Soal</button>
  </form>
</div>

</body>
</html>
