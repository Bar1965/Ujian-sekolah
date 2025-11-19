<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'guru') {
    header("Location: ../login.php");
    exit;
}
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
include 'header.php';
?>

<main class="guru-content">
    <?php
    switch ($page) {
        case 'soal':
            include 'kelola-soal.php';
            break;
        case 'nilai':
            include 'nilai.php';
            break;
        case 'profil':
            include 'profil.php';
            break;
        case 'tambah-soal':
            include 'tambah-soal.php';
            break;
        case 'hasil-ujian':
            include 'hasil-ujian.php';
            break;
        case 'jadwal-ujian':
            include 'jadwal-ujian.php';
            break;
        default:
            include 'beranda.php';
            break;
    }
    ?>
</main>

<?php include 'footer.php'; ?>
