<?php
    include '../db.php';

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }
    
    $jadwal = mysqli_query($conn, "
    SELECT ujian.*, mapel.nama_mapel
    FROM ujian
    JOIN mapel ON ujian.id_mapel = mapel.id_mapel
    WHERE mapel.id_mapel 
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
        <button onclick="document.getElementById('popup').style.display='block'" class="btn"><i class="fas fa-plus"></i> Tambah Jadwal</button>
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
                <th>Aksi</th>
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
                        <td>
                            <a href="edit-jadwal.php?id=<?= $row['id'] ?>" class="btn-edit-jadwal"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus-jadwal.php?id=<?= $row['id'] ?>" class="btn-hapus-jadwal"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div id="popup" class="modal">
            <div class="modal-content">
                <span onclick="document.getElementById('popup').style.display='none'" class="close">&times;</span>
                <h3>Tambah Jadwal Ujian</h3>
                <form action="insert-jadwal.php" method="post">
                    <input type="text" name="judul_ujian" placeholder="Judul Ujian" required><br>
                    <select name="id_mapel" required>
                        <option value="">-- Pilih Mapel --</option>
                        <?php
                        $mapel = mysqli_query($conn, "SELECT * FROM mapel WHERE id_mapel");
                        while ($m = mysqli_fetch_assoc($mapel)) {
                            echo "<option value='{$m['id_mapel']}'>{$m['nama_mapel']}</option>";
                        }
                        ?>
                </select><br>
                <input type="date" name="tanggal_ujian" required><br>
                <input type="time" name="waktu_mulai" required><br>
                <input type="number" name="durasi" placeholder="Durasi (menit)" required><br>
                <input type="text" name="kelas" placeholder="kelas" required><br>
                <select name="status">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select><br>
                <button type=submit>Simpan</button>
            </form>
            <div id="result"></div>
            </div>
        </div>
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