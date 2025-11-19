<?php
    include '../db.php';

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'guru') {
        header("Location: ../login.php");
        exit;
    }
    $id_guru = $_SESSION['user']['id'];
    
    $jadwal = mysqli_query($conn, "
    SELECT ujian.*, mapel.nama_mapel
    FROM ujian
    JOIN mapel ON ujian.id_mapel = mapel.id_mapel
    WHERE mapel.id_guru = $id_guru
    ORDER BY ujian.id_mapel ASC, ujian.tanggal_ujian ASC, ujian.waktu_mulai ASC
    ");
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Ujian</title>
    <link rel="stylesheet" href="jadw.css">
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-calendar"></i> Jadwal Ujian</h2>
        <table border="1" cellpadding="8" cellspacing="0" style="width=100%; border-collapse:collapse;">
            <thead style="background:#f0f0f0;">
                <th>No</th>
                <th>Mapel</th>
                <th>Judul Ujian</th>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Durasi (Menit)</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Token</th>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($jadwal)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_mapel'] ?></td>
                        <td><?= $row['judul_ujian'] ?></td>
                        <td><?= date('d-m-y', strtotime($row['tanggal_ujian'])) ?></td>
                        <td><?= date('H:i', strtotime($row['waktu_mulai'])) ?></td>
                        <td><?= $row['durasi'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td style="color:<?= $row['status'] === 'aktif' ? 'green' : ($row['status'] === 'selesai' ? 'gray' : 'orange') ?>">
                            <?= ucfirst($row['status']) ?>
                        </td>
                        <td><strong><?= $row['token'] ?? '-' ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script>
        document.getElementById('jadwalForm').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('insert-jadwal.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(data => {
                if (data === 'success') {
                    document.getElementById('result').innerHTML = "<p style='color:green;'><i class=fas fa-check-circle></i> Jadwal Berhasil Ditambahkan!</p>";
                    setTimeout(() => location.reload(), 1000);
                }
                else {
                    document.getElementById('result').innerHTML = "<p style='color:red;'> Data Gagal Ditambahkan" + data + "</p";
                }
            })
        }
    </script>
</body>
</html>