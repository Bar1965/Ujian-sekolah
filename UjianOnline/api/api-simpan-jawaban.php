<?php
include '../db.php';
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // Izinkan akses dari semua origin
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Jika metode request adalah OPTIONS (preflight), hentikan di sini
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Ambil input (JSON atau form)
$inputRaw = file_get_contents("php://input");
$inputJson = json_decode($inputRaw, true);

if (is_array($inputJson)) {
    $id_ujian = intval($inputJson['id_ujian'] ?? 0);
    $id_siswa = intval($inputJson['id_siswa'] ?? 0);
    $id_soal  = intval($inputJson['id_soal'] ?? 0);
    $jawaban  = isset($inputJson['jawaban']) ? $inputJson['jawaban'] : '';
} else {
    $id_ujian = intval($_POST['id_ujian'] ?? 0);
    $id_siswa = intval($_POST['id_siswa'] ?? 0);
    $id_soal  = intval($_POST['id_soal'] ?? 0);
    $jawaban  = isset($_POST['jawaban']) ? $_POST['jawaban'] : '';
}

$jawaban = mysqli_real_escape_string($conn, (string)$jawaban);

// Validasi parameter
if ($id_ujian <= 0 || $id_siswa <= 0 || $id_soal <= 0 || $jawaban === '') {
    echo json_encode(['status'=>'error','message' => 'Parameter tidak lengkap']);
    exit;
}

// Pastikan siswa ada di tabel user
$cek_user = mysqli_query($conn, "SELECT id FROM user WHERE id=$id_siswa LIMIT 1");
if (!$cek_user || mysqli_num_rows($cek_user) == 0) {
    echo json_encode(['status'=>'error','message' => 'ID siswa tidak valid']);
    exit;
}

// Cek apakah sudah ada jawaban
$cek = mysqli_query(
    $conn,
    "SELECT id_jawaban FROM jawaban 
     WHERE id_ujian=$id_ujian AND id_siswa=$id_siswa AND id_soal=$id_soal"
);

if ($cek && mysqli_num_rows($cek) > 0) {
    // update jawaban
    $q = mysqli_query(
        $conn,
        "UPDATE jawaban 
         SET jawaban='$jawaban' 
         WHERE id_ujian=$id_ujian AND id_siswa=$id_siswa AND id_soal=$id_soal"
    );
} else {
    // insert jawaban baru
    $q = mysqli_query(
        $conn,
        "INSERT INTO jawaban (id_ujian, id_siswa, id_soal, jawaban) 
         VALUES ($id_ujian, $id_siswa, $id_soal, '$jawaban')"
    );
}

if ($q) {
    echo json_encode(['status'=>'success','message' => 'Jawaban tersimpan']);
} else {
    echo json_encode(['status'=>'error','message' => 'DB error: ' . mysqli_error($conn)]);
}
