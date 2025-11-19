<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Izinkan akses dari semua origin
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Jika metode request adalah OPTIONS (preflight), hentikan di sini
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}
include '../db.php';

$id_siswa = $_POST['id_siswa'] ?? '';
$id_ujian = $_POST['id_ujian'] ?? '';
$id_soal  = $_POST['id_soal'] ?? '';
$jawaban  = strtoupper($_POST['jawaban'] ?? '');

if(!$id_siswa || !$id_ujian || !$id_soal) {
    echo json_encode(['status'=>'error','message'=>'Data tidak lengkap']);
    exit;
}

// Ambil kunci jawaban soal
$soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM soal WHERE id_soal=$id_soal"));
$benar = ($soal && $soal['jawaban'] === $jawaban) ? 1 : 0;

// Simpan jawaban
$cek = mysqli_query($conn, "SELECT * FROM jawaban_siswa 
                            WHERE id_siswa=$id_siswa AND id_ujian=$id_ujian AND id_soal=$id_soal");
if(mysqli_num_rows($cek)==0){
    mysqli_query($conn, "INSERT INTO jawaban_siswa (id_siswa,id_ujian,id_soal,jawaban,benar,waktu)
                         VALUES ($id_siswa,$id_ujian,$id_soal,'$jawaban',$benar,NOW())");
} else {
    mysqli_query($conn, "UPDATE jawaban_siswa 
                         SET jawaban='$jawaban', benar=$benar, waktu=NOW()
                         WHERE id_siswa=$id_siswa AND id_ujian=$id_ujian AND id_soal=$id_soal");
}

echo json_encode(['status'=>'success','benar'=>$benar]);
