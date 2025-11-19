<?php
include '../db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'guru') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola-soal.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data soal berdasarkan id
$query = mysqli_query($conn, "SELECT * FROM soal WHERE id_soal = $id");
$soal = mysqli_fetch_assoc($query);

if (!$soal) {
    echo "Soal tidak ditemukan!";
    exit;
}

// Jika form disubmit
if (isset($_POST['update'])) {
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['soal']);
    $tingkatan  = mysqli_real_escape_string($conn, $_POST['tingkatan']);
    $a = mysqli_real_escape_string($conn, $_POST['pilihan_a']);
    $b = mysqli_real_escape_string($conn, $_POST['pilihan_b']);
    $c = mysqli_real_escape_string($conn, $_POST['pilihan_c']);
    $d = mysqli_real_escape_string($conn, $_POST['pilihan_d']);
    $jawaban = strtoupper(mysqli_real_escape_string($conn, $_POST['jawaban']));

    $update = mysqli_query($conn, "UPDATE soal 
        SET soal='$pertanyaan', tingkatan='$tingkatan',
            pilihan_a='$a', pilihan_b='$b', pilihan_c='$c', pilihan_d='$d',
            jawaban='$jawaban'
        WHERE id_soal=$id");

    if ($update) {
        header("Location: dashboard.php?page=kelola-soal.php");
        exit;
    } else {
        echo "Gagal update soal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Soal</title>
  <link rel="stylesheet" href="edit-soal.css">
</head>
<body>
<div class="container">
  <h2><i class="fas fa-edit"></i> Edit Soal</h2>

  <form method="POST">
    <label>Pertanyaan</label>
    <textarea name="soal" required><?= htmlspecialchars($soal['soal']) ?></textarea>

    <label>Tingkatan</label>
    <select name="tingkatan" required>
      <option value="X" <?= $soal['tingkatan']=='X'?'selected':'' ?>>X</option>
      <option value="XI" <?= $soal['tingkatan']=='XI'?'selected':'' ?>>XI</option>
      <option value="XII" <?= $soal['tingkatan']=='XII'?'selected':'' ?>>XII</option>
    </select>

    <label>Pilihan A</label>
    <input type="text" name="pilihan_a" value="<?= htmlspecialchars($soal['pilihan_a']) ?>" required>

    <label>Pilihan B</label>
    <input type="text" name="pilihan_b" value="<?= htmlspecialchars($soal['pilihan_b']) ?>" required>

    <label>Pilihan C</label>
    <input type="text" name="pilihan_c" value="<?= htmlspecialchars($soal['pilihan_c']) ?>" required>

    <label>Pilihan D</label>
    <input type="text" name="pilihan_d" value="<?= htmlspecialchars($soal['pilihan_d']) ?>" required>

    <label>Jawaban Benar</label>
    <select name="jawaban" required>
      <option value="A" <?= $soal['jawaban']=='A'?'selected':'' ?>>A</option>
      <option value="B" <?= $soal['jawaban']=='B'?'selected':'' ?>>B</option>
      <option value="C" <?= $soal['jawaban']=='C'?'selected':'' ?>>C</option>
      <option value="D" <?= $soal['jawaban']=='D'?'selected':'' ?>>D</option>
    </select>

    <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
    <a href="dashboard.php?page=kelola-soal.php" class="btn-back">Kembali</a>
  </form>
</div>
</body>
</html>
