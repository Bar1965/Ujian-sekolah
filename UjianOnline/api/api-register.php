<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include '../db.php';

$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$level = $_POST['level'] ?? '';
$tingkatan = $_POST['tingkatan'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$response = [];

// Validasi dasar
if (empty($nama) || empty($username) || empty($password) || empty($level)) {
    $response['status'] = 'error';
    $response['message'] = 'Data tidak lengkap!';
    echo json_encode($response);
    exit;
}

// Cek apakah username sudah digunakan
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    $response['status'] = 'error';
    $response['message'] = 'Username sudah digunakan!';
    echo json_encode($response);
    exit;
}

// Simpan ke database
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$query = "INSERT INTO user (nama, username, password, level, tingkatan, kelas) VALUES ('$nama', '$username', '$password_hash', '$level', '$tingkatan', '$kelas')";

if (mysqli_query($conn, $query)) {
    $response['status'] = 'success';
    $response['message'] = 'Registrasi berhasil!';
} else {
    $response['status'] = 'error';
    $response['message'] = 'Terjadi kesalahan saat registrasi.';
}

echo json_encode($response);
