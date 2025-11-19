<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$id_ujian = intval($_POST['id_ujian']);
$id_soal = intval($_POST['id_soal']);
$jawaban = $_POST['jawaban'] ?? '';
$no = intval($_POST['no']);
$ragu = isset($_POST['ragu']) ? 1 : 0;

$_SESSION['jawaban'][$id_soal] = $jawaban;
$_SESSION['ragu'][$id_soal] = $ragu;

$sql = "INSERT INTO jawaban_siswa  (id_ujian, id_siswa, id_soal, jawaban, ragu) VALUES ('$id_ujian', '$user_id', '$id_soal', '$jawaban', '$ragu') ON DUPLICATE KEY UPDATE jawaban = '$jawaban', ragu='$ragu'";

mysqli_query($conn, $sql);

$sql2 = "INSERT INTO ujian_progress (user_id, ujian_id, soal_id, jawaban, waktu_tersisa) VALUES ('$user_id', '$id_ujian', '$id_soal', '$jawaban', '$waktu')
ON DUPLICATE KEY UPDATE soal_id = '$id_soal', jawaban = '$jawaban', waktu_tersisa = '$waktu', terakhir_update = NOW()";

mysqli_query($conn, $sql2);

$ujian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian"));
$jumlah_soal = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM soal WHERE id_mapel = {$ujian['id_mapel']}"));

// Simpan jawaban ke session
if (!isset($_SESSION['jawaban'])) {
    $_SESSION['jawaban'] = [];
}
$_SESSION['jawaban'][$id_soal] = $jawaban;

// Hitung jumlah soal
$ujian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian"));
$jumlah_soal = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM soal WHERE id_mapel = {$ujian['id_mapel']}"));

// Jika sudah soal terakhir, arahkan ke selesai
if ($no >= $jumlah_soal) {
    header("Location: selesai.php?id=$id_ujian");
    exit;
}

// Jika belum, lanjut ke soal berikutnya
header("Location: kerjakan-ujian.php?id=$id_ujian&no=" . ($no + 1));
exit;
