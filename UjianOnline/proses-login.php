<?php
session_start();
include 'db.php'; // koneksi ke database

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil user dari database
$result = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($result);

if ($user) {
    if ($user['level'] == 'admin') {
        // Admin cukup cocokkan langsung username & password (tanpa hash)
        if ($password === $user['password']) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'level' => $user['level'],
                'tingkatan' => $user['tingkatan'],
                'kelas' => $user['kelas']
            ];
            header("Location: admin/beranda.php");
            exit;
        } else {
            $_SESSION['error'] = "Password admin salah!";
            header("Location: login.php");
            exit;
        }
    } else {
        // Guru & Siswa tetap pakai password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'level' => $user['level'],
                'tingkatan' => $user['tingkatan'],
                'kelas' => $user['kelas']
            ];

            // Redirect sesuai role
            if ($user['level'] == 'guru') {
                header("Location: guru/dashboard.php");
            } elseif ($user['level'] == 'siswa') {
                header("Location: siswa/dashboard.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "Username atau password salah!";
            header("Location: login.php");
            exit;
        }
    }
} else {
    $_SESSION['error'] = "Username tidak ditemukan!";
    header("Location: login.php");
    exit;
}
