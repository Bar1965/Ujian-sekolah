<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// ✅ Ambil JSON body dari Flutter
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "JSON tidak terbaca"
    ]);
    exit;
}

// ✅ Ambil data utama
$id_ujian = $data["id_ujian"] ?? null;
$id_siswa = $data["id_siswa"] ?? null;
$jawaban  = $data["jawaban"] ?? [];

// ✅ Validasi
if (!$id_ujian || !$id_siswa || empty($jawaban)) {
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap (id_ujian / id_siswa / jawaban kosong)"
    ]);
    exit;
}

// KONEKSI DB
require_once "db.php";

// Variabel hitung hasil
$benar = 0;

// ✅ LOOP semua jawaban siswa
foreach ($jawaban as $j) {

    $id_soal = $j["id_soal"];
    $jawab_siswa = $j["jawaban"];

    // Ambil jawaban benar dari DB
    $q = mysqli_query($conn, "SELECT jawaban_benar FROM soal WHERE id = '$id_soal'");
    $row = mysqli_fetch_assoc($q);

    if (!$row) continue;

    $kunci = strtoupper($row["jawaban_benar"]);
    $jawab_siswa = strtoupper($jawab_siswa);

    // ✅ Hitung benar
    if ($jawab_siswa == $kunci) {
        $benar++;
    }

    // ✅ Simpan jawaban siswa ke tabel
    mysqli_query($conn, "
        INSERT INTO jawaban_siswa(id_ujian, id_siswa, id_soal, jawaban, ragu)
        VALUES ('$id_ujian', '$id_siswa', '$id_soal', '$jawab_siswa', '{$j["ragu"]}')
        ON DUPLICATE KEY UPDATE
            jawaban = VALUES(jawaban),
            ragu = VALUES(ragu)
    ");
}

// ✅ Hitung total soal
$q_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM soal WHERE id_ujian='$id_ujian'");
$total = mysqli_fetch_assoc($q_total)["total"] ?? 1;

// ✅ Hitung nilai
$nilai = ($benar / $total) * 100;

// ✅ Kirim response lengkap
echo json_encode([
    "status" => "success",
    "message" => "Jawaban berhasil dikumpulkan",
    "benar" => $benar,
    "total" => $total,
    "nilai" => round($nilai)
]);
exit;
