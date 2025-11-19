<?php
include '../db.php';
session_start();

// Cek login guru
if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data ujian berdasarkan ID
$jadwal = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT ujian.*, mapel.nama_mapel
    FROM ujian 
    JOIN mapel ON ujian.id_mapel = mapel.id_mapel
    WHERE ujian.id = $id
"));

if (!$jadwal) {
    echo "Data tidak ditemukan!";
    exit;
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul_ujian   = mysqli_real_escape_string($conn, $_POST['judul_ujian']);
    $id_mapel      = intval($_POST['id_mapel']);
    $tanggal_ujian = $_POST['tanggal_ujian'];
    $waktu_mulai   = $_POST['waktu_mulai'];
    $durasi        = intval($_POST['durasi']);
    $kelas         = mysqli_real_escape_string($conn, $_POST['kelas']);
    $status        = mysqli_real_escape_string($conn, $_POST['status']);

    $update = mysqli_query($conn, "
        UPDATE ujian 
        SET judul_ujian   = '$judul_ujian',
            id_mapel      = $id_mapel,
            tanggal_ujian = '$tanggal_ujian',
            waktu_mulai   = '$waktu_mulai',
            durasi        = $durasi,
            kelas         = '$kelas',
            status        = '$status'
        WHERE id = $id
    ");

    if ($update) {
        echo "<script>alert('Jadwal berhasil diperbarui!'); window.location='beranda.php?page=jadwal-ujian';</script>";
    } else {
        echo "<p style='color:red;'>Terjadi kesalahan: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal</title>
    <link rel="stylesheet" href="jadw.css">
</head>
<body>
    <div class="container">
        <h2>Edit Jadwal Ujian</h2>
        <form method="post">
            <label>Judul Ujian</label><br>
            <input type="text" name="judul_ujian" value="<?= $jadwal['judul_ujian'] ?>" required><br>

            <label>Mata Pelajaran</label><br>
            <select name="id_mapel" required>
                <?php
                $id_guru = $_SESSION['user']['id'];
                $mapel = mysqli_query($conn, "SELECT * FROM mapel WHERE id_mapel");
                while ($m = mysqli_fetch_assoc($mapel)) {
                    $selected = $m['id_mapel'] == $jadwal['id_mapel'] ? 'selected' : '';
                    echo "<option value='{$m['id_mapel']}' $selected>{$m['nama_mapel']}</option>";
                }
                ?>
            </select><br>

            <label>Tanggal Ujian</label><br>
            <input type="date" name="tanggal_ujian" value="<?= $jadwal['tanggal_ujian'] ?>" required><br>

            <label>Waktu Mulai</label><br>
            <input type="time" name="waktu_mulai" value="<?= $jadwal['waktu_mulai'] ?>" required><br>

            <label>Durasi (menit)</label><br>
            <input type="number" name="durasi" value="<?= $jadwal['durasi'] ?>" required><br>

            <label>Kelas</label><br>
            <input type="text" name="kelas" value="<?= $jadwal['kelas'] ?>" required><br>

            <label>Status</label><br>
            <select name="status">
                <option value="aktif" <?= $jadwal['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="belum" <?= $jadwal['status'] === 'belum' ? 'selected' : '' ?>>Belum</option>
                <option value="selesai" <?= $jadwal['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
            </select><br><br>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="jadwal.php" class="btn">Kembali</a>
        </form>
    </div>
</body>
</html>
