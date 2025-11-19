<?php
include '../db.php';

// Pastikan ada parameter id_soal
if (isset($_GET['id_soal'])) {
    $id_soal = $_GET['id_soal'];

    // Query hapus soal
    $delete = mysqli_query($conn, "DELETE FROM soal WHERE id_soal = '$id_soal'");

    if ($delete) {
        echo "<script>
            alert('Soal berhasil dihapus!');
            window.location.href='dashboard.php?page=kelola-soal.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus soal!');
            window.location.href='dashboard.php?page=kelola-soal.php';
        </script>";
    }
} else {
    // Jika tidak ada parameter
    header("Location: dashboard.php?page=kelola-soal.php");
    exit;
}
?>
