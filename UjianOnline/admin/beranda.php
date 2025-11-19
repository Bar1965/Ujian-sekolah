<?php
    session_start();
    include '../db.php';

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }

    $jml_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM user WHERE level = 'siswa'"))['total'];
    $jml_guru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM user WHERE level = 'guru'"))['total'];
    $jml_mapel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM mapel"))['total'];
    $jml_soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM soal"))['total'];
    $jml_ujian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM ujian"))['total'];

    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="beranda3.css">
    <title>Halaman Admin</title>
</head>
<body>
    <div class="sidebar">
        <h2>Menu Admin</h2>
        <ul>
            <li><a href="beranda.php?page=dashboard"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="beranda.php?page=data-user"><i class="fas fa-users"></i> <span>Data User</span></a></li>
            <li><a href="beranda.php?page=jadwal-ujian"><i class="fas fa-calendar-alt"></i> <span>Jadwal Ujian</span></a></li>
            <li><a href="beranda.php?page=insert-mapel"><i class="fas fa-book-medical"></i> <span>Tambah Mapel Ujian</span></a></li>
            <li><a href="beranda.php?page=mapel-ujian"><i class="fas fa-book"></i> <span>Mapel Ujian</span></a></li>
            <li><a href="beranda.php?page=ujian-siswa"><i class="fas fa-user-graduate"></i> <span>Ujian Siswa</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Log Out</span></a></li>
        </ul>
    </div>
    <div class="main-content">
        <?php
            switch($page) {
                case 'data-user':
                    include 'data-user.php';
                    break;
                case 'jadwal-ujian':
                    include 'jadwal-ujian.php';
                    break;
                case 'insert-mapel':
                    include 'insert-mapel.php';
                    break;
                case 'mapel-ujian':
                    include 'mapel.php';
                    break;
                case 'ujian-siswa':
                    include 'ujian-siswa.php';
                    break;
                default:
                    include 'dashboard.php';
                    break;
            }
        ?>
    </div>
</body>
</html>