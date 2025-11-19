<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}
$id_siswa = $_SESSION['user']['id'];
$tingkatan = $_SESSION['user']['tingkatan'];
$kelas_siswa = $_SESSION['user']['kelas'];



// Ambil data mapel yang tersedia
$ujian = mysqli_query($conn, "SELECT * FROM ujian WHERE status = 'aktif' AND kelas = '$tingkatan'");
if(!$ujian || mysqli_num_rows($ujian) == 0) {
    echo "Ujian Untuk Kelas $kelas_siswa Tidak Ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mulai Ujian</title>
    <link rel="stylesheet" href="ujian.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h2><i class="fas fa-pen-alt"></i> Daftar Ujian</h2>
            <p>Selamat datang, <?= $_SESSION['user']['nama']; ?> (<?= $kelas_siswa ?>)</p>
        </header>

        <div class="ujian-list">
            <?php while ($mapel = mysqli_fetch_assoc($ujian)): ?>
                <?php
                    $id_ujian = $mapel['id'];
                    $cek = mysqli_query($conn, "SELECT * FROM hasil_ujian WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa"); 
                    
                    $data_ujian = mysqli_fetch_assoc($cek);

                    $status_ujian = $data_ujian['status'] ?? '';


                    $sudah_dikerjakan = ($status_ujian === 'selesai');
                    $lanjut_ujian = ($status_ujian === 'aktif');

                    if ($lanjut_ujian) {
                        $cek_jawaban = mysqli_query($conn, "SELECT COUNT(*) as jawaban FROM jawaban WHERE id_ujian = $id_ujian AND id_siswa = $id_siswa");
                        $row_jawaban = mysqli_fetch_assoc($cek_jawaban);
                        $nomor_terakhir = max(1, $row_jawaban['jawaban'] + 1);
                    }
                ?>
                <div class="ujian-box">
                    <h3><i class="fas fa-book"></i> <?= $mapel['judul_ujian']; ?></h3>
                    <h3><i class="fas fa-clock"></i> <?= $mapel['durasi']; ?> Menit</h3>
                    <h3><i class="fas fa-clock"></i> <?= $mapel['waktu_mulai']; ?></h3>
                    <?php if ($sudah_dikerjakan): ?>
                    <button class="btn-ujian-selesai disabled" disabled>
                        <i class="fas fa-check-circle"></i><a href="" class="a-sudah-dikerjakan"> Sudah Dikerjakan</a>
                    </button>
                    <?php elseif ($lanjut_ujian): ?>
                    <a href="kerjakan-ujian.php?id=<?= $mapel['id'] ?>&no=<?= $nomor_terakhir ?>" class="btn-ujian">
                        <i class="fas fa-redo"></i> Lanjut Ujian
                    </a>
                    <?php else: ?>
                    <p>Ujian tersedia untuk mata pelajaran ini.</p>
                        <a href="konfirmasi-ujian.php?id=<?= $mapel['id'] ?>" class="btn-ujian"><i class="fas fa-play"></i> Mulai Ujian</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
            <a href="dashboard.php" class="btn-ujian">Kembali</a>
        </div>
    </div>
</body>
</html>
