<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$id_ujian = intval($_GET['id']);
$id_siswa = $_SESSION['user']['id'];
$jawaban_siswa = $_SESSION['jawaban'] ?? [];

$ujian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian"));

$tingkatan = $ujian['kelas'];

$soal_query = mysqli_query($conn, "SELECT * FROM soal WHERE id_mapel = {$ujian['id_mapel']} AND tingkatan = '$tingkatan'");
$jumlah_soal = mysqli_num_rows($soal_query);


$jumlah_benar = 0;
while($soal = mysqli_fetch_assoc($soal_query)) {
    $id_soal = $soal['id_soal'];
    $jawaban_benar = strtoupper($soal['jawaban']);
    $jawaban_user = strtoupper($jawaban_siswa[$id_soal] ?? '');
    if($jawaban_user === $jawaban_benar) {
        $jumlah_benar++;
    }
}

$skor = $jumlah_benar;
$nilai = ($jumlah_soal > 0) ? ($jumlah_benar/ $jumlah_soal) * 100 : 0;

$cek = mysqli_query($conn, "SELECT * FROM hasil_ujian WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa");
if (mysqli_num_rows($cek) === 0) {
    mysqli_query($conn, "INSERT INTO hasil_ujian(id_ujian, id_siswa, skor, nilai, status, waktu_selesai) VALEUS ($id_ujian, $id_siswa, $skor, $nilai, 'selesai', NOW())");
} else {
    mysqli_query($conn, "UPDATE hasil_ujian SET skor = $skor, nilai = $nilai, status = 'selesai', waktu_selesai = NOW() WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa");
}

unset($_SESSION['jawaban']);
unset($_SESSION['waktu_mulai']);
unset($_SESSION['soal_acak']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="selesai-ujian.css">
    <title>Ujian Selesai</title>
</head>
<body>
    <div class="popup">
        <h2>Ujian Selesai</h2>
        <p>Jawaban Benar: <?= $jumlah_benar; ?> dari <?= $jumlah_soal; ?> Soal</p>
        <p>Nilai Anda: <?= round($nilai, 2); ?></p>
        <p>Silahkan kembali ke Dashboard atau menu Ujian untuk mengambil ujian berikutnya!</p>
        <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
        <a href="ujian.php" class="btn">Menu Ujian</a>
    </div>
</body>
</html>
