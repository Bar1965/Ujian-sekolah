<?php
// === HEADER CORS & JSON ===
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// === Preflight check ===
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include '../db.php';

// === Debug Mode ===
$DEBUG = true; // ubah ke false di production

// Ambil input (mendukung JSON atau form-data)
$inputRaw = file_get_contents("php://input");
$inputJson = json_decode($inputRaw, true);
if (is_array($inputJson)) {
    $id_ujian = isset($inputJson['id_ujian']) ? intval($inputJson['id_ujian']) : 0;
    $id_siswa = isset($inputJson['id_siswa']) ? trim($inputJson['id_siswa']) : '';
    $no       = isset($inputJson['no']) ? max(1, intval($inputJson['no'])) : 1;
    $jawaban  = isset($inputJson['jawaban']) ? trim($inputJson['jawaban']) : '';
} else {
    $id_ujian = isset($_POST['id_ujian']) ? intval($_POST['id_ujian']) : 0;
    $id_siswa = isset($_POST['id_siswa']) ? trim($_POST['id_siswa']) : '';
    $no       = isset($_POST['no']) ? max(1, intval($_POST['no'])) : 1;
    $jawaban  = isset($_POST['jawaban']) ? trim($_POST['jawaban']) : '';
}

if ($id_ujian <= 0 || $id_siswa === '') {
    echo json_encode(['status'=>'error','message' => 'Parameter tidak lengkap', 'debug' => $_POST]);
    exit;
}

// Ambil data ujian
$q_ujian = mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian");
$ujian = mysqli_fetch_assoc($q_ujian);
if (!$ujian) {
    echo json_encode(['status'=>'error','message' => 'Ujian tidak ditemukan']);
    exit;
}

$tingkatan = mysqli_real_escape_string($conn, $ujian['kelas']);
$id_mapel  = intval($ujian['id_mapel']);
$durasi    = intval($ujian['durasi']); // menit

// Cek apakah siswa sudah punya urutan soal
$q_cek = mysqli_query($conn, "SELECT urutan_soal FROM soal_siswa WHERE id_ujian=$id_ujian AND id_siswa='".mysqli_real_escape_string($conn,$id_siswa)."' LIMIT 1");
if ($q_cek && mysqli_num_rows($q_cek) > 0) {
    $row = mysqli_fetch_assoc($q_cek);
    $soal_ids = json_decode($row['urutan_soal'], true);
} else {
    $q_soal = mysqli_query($conn, "SELECT id_soal FROM soal WHERE id_mapel=$id_mapel AND tingkatan='$tingkatan'");
    $soal_ids = [];
    while ($r = mysqli_fetch_assoc($q_soal)) {
        $soal_ids[] = intval($r['id_soal']);
    }

    if (empty($soal_ids)) {
        echo json_encode(['status'=>'error','message' => 'Tidak ada soal untuk ujian ini']);
        exit;
    }

    shuffle($soal_ids);
    $json_ids = mysqli_real_escape_string($conn, json_encode($soal_ids));
    mysqli_query($conn, "INSERT INTO soal_siswa (id_ujian,id_siswa,urutan_soal) VALUES ($id_ujian,'".mysqli_real_escape_string($conn,$id_siswa)."','$json_ids')");
}

$jumlah_soal = count($soal_ids);
$no = min($no, $jumlah_soal);
$id_soal = $soal_ids[$no - 1];

// Simpan jawaban bila dikirim (mendukung jawaban kosong jika ingin menghapus)
if ($jawaban !== '') {
    $cek_jawab = mysqli_query($conn, "SELECT id FROM jawaban WHERE id_ujian=$id_ujian AND id_siswa='".mysqli_real_escape_string($conn,$id_siswa)."' AND id_soal=$id_soal");
    if ($cek_jawab && mysqli_num_rows($cek_jawab) > 0) {
        mysqli_query($conn, "UPDATE jawaban SET jawaban='".mysqli_real_escape_string($conn,$jawaban)."' WHERE id_ujian=$id_ujian AND id_siswa='".mysqli_real_escape_string($conn,$id_siswa)."' AND id_soal=$id_soal");
    } else {
        mysqli_query($conn, "INSERT INTO jawaban (id_ujian,id_siswa,id_soal,jawaban) VALUES ($id_ujian,'".mysqli_real_escape_string($conn,$id_siswa)."',$id_soal,'".mysqli_real_escape_string($conn,$jawaban)."')");
    }
}

// Ambil soal & jawaban siswa
$q_soal = mysqli_query($conn, "SELECT * FROM soal WHERE id_soal=$id_soal");
$soal = mysqli_fetch_assoc($q_soal);

$jawaban_siswa = '';
$q_jwb = mysqli_query($conn, "SELECT jawaban FROM jawaban WHERE id_ujian=$id_ujian AND id_siswa='".mysqli_real_escape_string($conn,$id_siswa)."' AND id_soal=$id_soal");
if ($q_jwb && mysqli_num_rows($q_jwb) > 0) {
    $jawaban_siswa = mysqli_fetch_assoc($q_jwb)['jawaban'];
}

// waktu_sisa: jika ada mekanisme session/time tracking yang berbeda di server,
 // Anda bisa menggantinya. Untuk sekarang beri fallback durasi * 60 detik.
$waktu_sisa = $durasi * 60;

$response = [
    'status'      => 'success',
    'id_soal'     => intval($soal['id_soal']),
    'soal'        => $soal['soal'],
    'pilihan_a'   => $soal['pilihan_a'],
    'pilihan_b'   => $soal['pilihan_b'],
    'pilihan_c'   => $soal['pilihan_c'],
    'pilihan_d'   => $soal['pilihan_d'],
    'jawaban'     => $jawaban_siswa,
    'nomor'       => $no,
    'jumlah_soal' => $jumlah_soal,
    'durasi'      => $durasi,
    'waktu_sisa'  => $waktu_sisa
];

if ($DEBUG) {
    $response['debug'] = [
        'post_data' => is_array($_POST) ? $_POST : [],
        'input_json' => $inputJson,
        'soal_ids' => $soal_ids,
        'id_soal_aktif' => $id_soal
    ];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
