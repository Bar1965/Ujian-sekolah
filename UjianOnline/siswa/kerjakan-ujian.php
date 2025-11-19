<?php
include '../db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: login.php");
    exit;
}

$id_siswa = $_SESSION['user']['id'];
$tingkatan = $_SESSION['user']['tingkatan'];
$id_ujian = isset($_GET['id']) ? intval($_GET['id']) : 0;
$no = isset($_GET['no']) ? intval($_GET['no']) : 1;

// Cek apakah ada record hasil ujian untuk siswa ini
$cek_hasil  = mysqli_query($conn, "SELECT * FROM hasil_ujian WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa");

if (mysqli_num_rows($cek_hasil) == 0) {
    // Kalau belum ada, buat baru dengan status aktif
    mysqli_query($conn, "INSERT INTO hasil_ujian (id_ujian, id_siswa, status, waktu_selesai) 
                         VALUES ($id_ujian, $id_siswa, 'aktif', NOW())");
} else {
    // Kalau sudah ada, pastikan status tetap aktif
    mysqli_query($conn, "UPDATE hasil_ujian SET status = 'aktif' 
                         WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa");
}

// Ambil data ujian
$ujian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian AND status = 'aktif'"));
if (!$ujian) {
    echo "Ujian tidak ditemukan.";
    exit;
}

// Acak soal sekali saja per ujian
if (!isset($_SESSION['soal_acak'][$id_ujian])) {
    $soal_all = mysqli_query($conn, "SELECT id_soal FROM soal WHERE id_mapel = {$ujian['id_mapel']} AND tingkatan = '$tingkatan'");
    $soal_ids = [];
    while ($row = mysqli_fetch_assoc($soal_all)) {
        $soal_ids[] = $row['id_soal'];
    }
    shuffle($soal_ids);
    $_SESSION['soal_acak'][$id_ujian] = $soal_ids;
}

// Timer: simpan waktu mulai di session
if (!isset($_SESSION['waktu_mulai'][$id_ujian])) {
    $_SESSION['waktu_mulai'][$id_ujian] = time();
}
if ($no == 1 && empty($_SESSION['jawaban'])) {
    $_SESSION['waktu_mulai'][$id_ujian] = time();
}

// Hitung waktu sisa
$waktu_mulai = $_SESSION['waktu_mulai'][$id_ujian];
$durasi_detik = $ujian['durasi'] * 60;
$waktu_sisa = $durasi_detik - (time() - $waktu_mulai);

if ($waktu_sisa <= 0) {
    // Kalau waktu habis, langsung alihkan ke selesai.php
    header("Location: selesai.php?id=$id_ujian");
    exit;
}

// Ambil semua soal
$soal_ids = $_SESSION['soal_acak'][$id_ujian];
$jumlah_soal = count($soal_ids);

if ($no > $jumlah_soal) {
    // Kalau soal sudah habis, alihkan ke selesai.php
    header("Location: selesai.php?id=$id_ujian");
    exit;
}

// Ambil soal ke-$no  
$id_soal_acak = $soal_ids[$no - 1];
$soal_query = mysqli_query($conn, "SELECT * FROM soal WHERE id_soal = $id_soal_acak AND tingkatan = '$tingkatan'");
$soal = mysqli_fetch_assoc($soal_query);

if (!$soal) {
    echo "Soal tidak ditemukan.";
    exit;
}

// Cek jawaban sebelumnya di session
$jawaban_terisi = $_SESSION['jawaban'][$soal['id_soal']] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ujian: <?= $ujian['judul_ujian'] ?></title>
  <link rel="stylesheet" href="kerjakan-ujiannya3.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>
    let durasi = <?= $waktu_sisa ?>;
    function countdown() {
      if (durasi <= 0) {
        alert("Waktu habis! Jawaban akan dikumpulkan.");
        document.getElementById("ujianForm").submit();
      } else {
        let menit = Math.floor(durasi / 60);
        let detik = durasi % 60;
        document.getElementById("timer").innerHTML = "Sisa Waktu: " + menit + "m " + detik + "s";
        durasi--;
        setTimeout(countdown, 1000);
      }
    }

    window.onload = countdown;
    document.addEventListener('contextmenu', event => event.preventDefault());

    document.onkeydown = function(e) {
      if (e.ctrlKey && (e.key === "u" || e.key === "c" || e.key === "v" || e.key === "x")) {
        return false;
      }
      if (e.key === "F12" || (e.ctrlKey && e.shiftKey && e.key === "I")) {
        return false;
      }
    }
  </script>
</head>
<body>
  <div class="container">
    <h2><?= $ujian['judul_ujian'] ?></h2>
    <div id="timer"></div>

    <form id="ujianForm" method="post" action="simpan-jawaban.php">
      <input type="hidden" name="id_ujian" value="<?= $id_ujian ?>">
      <input type="hidden" name="id_soal" value="<?= $soal['id_soal'] ?>">
      <input type="hidden" name="no" value="<?= $no ?>">

      <div class="soal-box">
        <p><strong><?= $soal['soal'] ?></strong></p>
        <?php foreach (['A', 'B', 'C', 'D'] as $opsi): ?>
          <label>
            <input type="radio" name="jawaban" value="<?= $opsi ?>" <?= $jawaban_terisi === $opsi ? 'checked' : '' ?> required>
            <?= $opsi ?>. <?= $soal['pilihan_' . strtolower($opsi)] ?>
          </label><br>
        <?php endforeach; ?>
      </div>

      <div class="nav-buttons">
        <?php if ($no > 1): ?>
          <a href="kerjakan-ujian.php?id=<?= $id_ujian ?>&no=<?= $no - 1 ?>" class="btn">⬅ Sebelumnya</a>
        <?php endif; ?>
        <label class="ragu-label">
          <input type="checkbox" name="ragu" value="1" 
          <?= (isset($_SESSION['ragu'][$soal['id_soal']]) && $_SESSION['ragu'][$soal['id_soal']] == 1) ? 'checked' : '' ?>>
          Ragu-Ragu
        </label>
        <button type="submit" class="btn">
          <?= $no < $jumlah_soal ? 'Simpan & Lanjut ➡' : 'Kumpulkan Jawaban' ?>
        </button>
      </div>
    </form>

   <div class="daftar-soal">
  <h4><i class="fas fa-book"></i> Daftar Soal</h4>
  <?php for ($i = 1; $i <= $jumlah_soal; $i++): 
    $id_soal_temp = $soal_ids[$i-1];
    $cls = "";

    if ($i == $no) {
        $cls = "active";
    }
    if (isset($_SESSION['jawaban'][$id_soal_temp]) && $_SESSION['jawaban'][$id_soal_temp] != "") {
        $cls = "jawab"; // biru kalau sudah jawab
    }
    if (isset($_SESSION['ragu'][$id_soal_temp]) && $_SESSION['ragu'][$id_soal_temp] == 1) {
        $cls = "ragu"; // override jadi kuning kalau ragu
    }
  ?>
    <a href="kerjakan-ujian.php?id=<?= $id_ujian ?>&no=<?= $i ?>" 
       class="soal-link <?= $cls ?>">
       Soal <?= $i ?>
    </a>
  <?php endfor; ?>
</div>
  </div>
</body>
</html>
