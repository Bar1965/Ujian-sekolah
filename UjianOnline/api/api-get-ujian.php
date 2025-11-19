<?php
// ==========================
// ✅ CONFIG DASAR
// ==========================
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Jika request adalah OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include '../db.php';

// ==========================
// ✅ AMBIL DATA INPUT (JSON ATAU FORM)
// ==========================
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$id_siswa = $data['id_siswa'] ?? ($_POST['id_siswa'] ?? '');
$tingkatan = $data['tingkatan'] ?? ($_POST['tingkatan'] ?? '');

// Debug log (optional, bisa dihapus jika tidak mau ada file)
file_put_contents(__DIR__ . '/debug.txt', date('Y-m-d H:i:s') . " | id_siswa=$id_siswa | tingkatan=$tingkatan\n", FILE_APPEND);

// ==========================
// ✅ VALIDASI PARAMETER
// ==========================
if (empty($id_siswa) || empty($tingkatan)) {
    echo json_encode(['error' => 'Parameter tidak lengkap']);
    exit;
}

// ==========================
// ✅ AMBIL DATA UJIAN
// ==========================
$queryUjian = mysqli_query($conn, "
    SELECT * FROM ujian 
    WHERE status = 'aktif' AND kelas = '$tingkatan'
");

if (!$queryUjian) {
    echo json_encode(['error' => 'Gagal mengambil data ujian']);
    exit;
}

$result = [];

while ($ujian = mysqli_fetch_assoc($queryUjian)) {
    $id_ujian = intval($ujian['id']);

    // Cek apakah siswa sudah mulai atau menyelesaikan ujian
    $cekHasil = mysqli_query($conn, "
        SELECT status FROM hasil_ujian 
        WHERE id_ujian = $id_ujian AND id_siswa = '$id_siswa' 
        LIMIT 1
    ");
    $dataHasil = mysqli_fetch_assoc($cekHasil);
    $status_ujian = $dataHasil['status'] ?? '';

    // Hitung nomor terakhir (jika ujian sedang aktif)
    $nomor_terakhir = 1;
    if ($status_ujian === 'aktif') {
        $cekJawaban = mysqli_query($conn, "
            SELECT COUNT(*) as jml 
            FROM jawaban 
            WHERE id_ujian = $id_ujian AND id_siswa = '$id_siswa'
        ");
        $rowJawaban = mysqli_fetch_assoc($cekJawaban);
        $nomor_terakhir = max(1, intval($rowJawaban['jml']) + 1);
    }

    // Tambahkan ke array hasil
    $result[] = [
        'id' => $id_ujian,
        'judul_ujian' => $ujian['judul_ujian'] ?? 'Tanpa Judul',
        'durasi' => intval($ujian['durasi'] ?? 0),
        'waktu_mulai' => $ujian['waktu_mulai'] ?? '-',
        'status_ujian' => $status_ujian,
        'nomor_terakhir' => $nomor_terakhir
    ];
}

// ==========================
// ✅ KIRIM HASIL JSON
// ==========================
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
