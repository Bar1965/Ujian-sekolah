<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_mapel   = $_POST['id_mapel'];
    $tingkatan  = $_POST['tingkatan']; // sesuai kolom di tabel
    $soal       = mysqli_real_escape_string($conn, $_POST['soal']);
    $pilihan_a  = $_POST['pilihan_a'];
    $pilihan_b  = $_POST['pilihan_b'];
    $pilihan_c  = $_POST['pilihan_c'];
    $pilihan_d  = $_POST['pilihan_d'];
    $jawaban    = strtoupper($_POST['jawaban']);

    $query = "INSERT INTO soal (id_mapel, tingkatan, soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban)
              VALUES ('$id_mapel', '$tingkatan', '$soal', '$pilihan_a', '$pilihan_b', '$pilihan_c', '$pilihan_d', '$jawaban')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php?page=kelola-soal.php?status=sukses");
        exit;
    } else {
        echo "Gagal menambahkan soal: " . mysqli_error($conn);
    }
}
?>
