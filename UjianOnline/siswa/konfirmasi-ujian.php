<?php
    session_start();
    include '../db.php';

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
        header("Location: ../login.php");
        exit;
    }

    $id_siswa = $_SESSION['user']['id'];
    $id_ujian = $_GET['id'] ?? 0;

    $ujian = mysqli_query($conn, "SELECT * FROM ujian WHERE id = $id_ujian");
    $data_ujian = mysqli_fetch_assoc($ujian);

    if(!$data_ujian) {
        echo "Ujian Tidak Ditemukan.";
        exit;
    }

    if(isset($_POST['submit'])) {
        $token_input = isset($_POST['token']) ? trim($_POST['token']) : '';

        if($token_input !== '' && $token_input === $data_ujian['token']) {
            header("Location: kerjakan-ujian.php?id=". $id_ujian);
            exit;
        }
        else {
            $error = "Token yang Anda Masukkan Salah Atau Kosong.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Konfirmasi Ujian</title>
    <link rel="stylesheet" href="konfirmasi.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-check-circle"></i> Konfirmasi Ujian</h2>
        <p><i class="fas fa-user-graduate"></i> Nama: <?= $_SESSION['user']['nama']; ?></p>
        <p><i class="fas fa-book-open"></i> Judul Ujian: <?= $data_ujian['judul_ujian']; ?></p>
        <p><i class="fas fa-hourglass-half"></i> Durasi: <?= $data_ujian['durasi']; ?> Menit</p>
        <p><i class="fas fa-calendar-alt"></i> Tanggal: <?= $data_ujian['tanggal_ujian']; ?> </p>
        <p><i class="fas fa-clock"></i> Jam: <?= $data_ujian['waktu_mulai']; ?></</p>

        <?php if(isset($error)): ?>
            <p style="color:red;"><?= $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="token"><i class="fas fa-key"></i> Masukkan Token Ujian:</label>
            <input type="text" name="token" id="token" maxlength="6" required>
            <br><br>
            <button type="submit" name="submit" class="btn-ujian">
                <i class="fas fa-unlock"></i> Konfirmasi & Mulai
            </button>
        </form>
    </div>
</body>
</html>