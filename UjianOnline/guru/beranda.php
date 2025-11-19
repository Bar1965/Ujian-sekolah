<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="beranda.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
</head>
<body>
        <div class="card">
            <h2>Selamat Datang, <?= $_SESSION['user']['nama']; ?></h2>
            <p>Gunakan Sidebar Untuk Mengelola Soal dan Ujian. Aplikasi Ujain Online ini Memudahkan Anda Dalam Menyusun, Menjadwalkan, dan Mengevaluasi Hasil Ujian Siswa secara efisiesn</p>
        </div>
</body>
</html>