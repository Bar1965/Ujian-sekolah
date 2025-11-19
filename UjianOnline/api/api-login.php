<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include '../db.php';


$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$response = [];

if (empty($username) || empty($password)) {
    $response['status'] = 'error';
    $response['message'] = 'Username dan password wajib diisi.';
    echo json_encode($response);
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($result);

if ($user) {
    $isAdmin = $user['level'] === 'admin';
    $isValid = $isAdmin ? ($password === $user['password']) : password_verify($password, $user['password']);

    if ($isValid) {
        $response['status'] = 'success';
        $response['message'] = 'Login berhasil.';
        $response['data'] = [
            'id_siswa' => $user['id'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'level' => $user['level'],
            'tingkatan' => $user['tingkatan'],
            'kelas' => $user['kelas']
        ];
    } else {
        $response['status'] = 'error';
        $response['message'] = $isAdmin ? 'Password admin salah.' : 'Password salah.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Username tidak ditemukan.';
}

echo json_encode($response);
