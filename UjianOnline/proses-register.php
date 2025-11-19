<?php
session_start();
include 'db.php'; // koneksi ke database

// Ambil data dari form
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi'];
$level = $_POST['level'];
$tingkatan = $_POST['tingkatan'];
$kelas = $_POST['kelas'];

// Validasi
if ($password !== $konfirmasi) {
  $_SESSION['error'] = "Password dan konfirmasi tidak cocok!";
  header("Location: register.php");
  exit;
}

// Cek apakah username/email sudah digunakan
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
  $_SESSION['error'] = "Username atau email sudah digunakan!";
  header("Location: register.php");
  exit;
}

// Simpan ke database
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$query = "INSERT INTO user (nama, username, password, level, tingkatan , kelas) VALUES ('$nama', '$username', '$password_hash', '$level','$tingkatan', '$kelas')";

if (mysqli_query($conn, $query)) {
  $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
  header("Location: login.php");
} else {
  $_SESSION['error'] = "Terjadi kesalahan saat registrasi.";
  header("Location: register.php");
}
?>
