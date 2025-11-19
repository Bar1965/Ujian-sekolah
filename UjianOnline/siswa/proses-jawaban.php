<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

$id_siswa = $_SESSION['user']['id'];
$id_ujian = isset($_POST['id_ujian']) ? intval($_POST['id_ujian']) : 0;
$jawaban_siswa = $_POST['jawaban'] ?? [];

if ($id_ujian <= 0 || !isset($_POST['jawaban']) || !is_array($_POST['jawaban'])) {
    echo "Data tidak lengkap.";
    exit;
}


// Ambil semua soal dan kunci jawaban
$soal_query = mysqli_query($conn, "SELECT id_soal, jawaban FROM soal 
    WHERE id_mapel = (SELECT id_mapel FROM ujian WHERE id = $id_ujian)");

$skor = 0;
$total_soal = mysqli_num_rows($soal_query);

// Simpan jawaban siswa dan hitung skor
while ($soal = mysqli_fetch_assoc($soal_query)) {
    $id_soal = $soal['id_soal'];
    $kunci = strtoupper(trim($soal['jawaban']));
    $jawaban = strtoupper(trim($jawaban_siswa[$id_soal] ?? ''));

    // Simpan jawaban
    mysqli_query($conn, "INSERT INTO jawaban (id_ujian, id_siswa, id_soal, jawaban)
    VALUES ($id_ujian, $id_siswa, $id_soal, '$jawaban')
    ON DUPLICATE KEY UPDATE jawaban = '$jawaban'");

    // Hitung skor
    if ($jawaban === $kunci) {
        $skor++;
    }
}

// Hitung persentase skor
$nilai = round(($skor / $total_soal) * 100);

// Simpan hasil ujian
mysqli_query($conn, "INSERT INTO hasil_ujian (id_ujian, id_siswa, skor, nilai, waktu_selesai)
    VALUES ($id_ujian, $id_siswa, $skor, $nilai, NOW())
    ON DUPLICATE KEY UPDATE nilai = $nilai, waktu_selesai = NOW()");


// Redirect ke halaman hasil
header("Location: dashboard.php");
exit;
?>
