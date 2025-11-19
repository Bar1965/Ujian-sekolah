<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // Izinkan akses dari semua origin
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Jika metode request adalah OPTIONS (preflight), hentikan di sini
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}
include '../db.php';

$id_ujian = $_POST['id_ujian'] ?? 0;

$ujian = mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian");
$data = mysqli_fetch_assoc($ujian);

echo json_encode($data ?: []);
?>
