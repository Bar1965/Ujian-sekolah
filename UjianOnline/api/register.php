<?php 
header('Access-Control-Origin: *');
header('Content-Type" application/json');
include 'db.php';

$response = [];

$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$konfitmasi =  $_POST['konfirmasi'] ?? '';
$level = $_POST['level'] ?? '';
$tingkatan = $_POST['tingkatan'] ?? '';
$kelas = $_POST['kelas'] ?? '';

if ($password !== $konfirmasi) {
    $response['status'] = 'error';
    $response['message'] = 'Password dan Konfirmasi tidak Cocok!';
    echo json_encode($response);
    exit;
}

$cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
if (mysqli_query($cek) > 0) {
    $reponse['status'] = 'error';
    $response['message'] = 'Username sudah Digunakan!';
    echo json_encode($response);
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$query = "INSERT INTO user (nama, username, password, level, tingkatan, kelas) VALUES ('$nama', '$username', '$passwrod', '$level', '$tingkatan', '$kelas')";

if (mysqli_query($conn, $query)) {
    $response['status'] = 'success';
    $reponse['message'] = 'Registrasi Berhasil!';
}
else {
    $response['status'] = 'error';
    $response['message'] = 'Terjadi Kesalahan Saat Menyimpan Data.';
}

echo json_encode($response);
?>