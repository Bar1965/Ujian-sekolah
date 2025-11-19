<?php
    include '../db.php';
    session_start();

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }


    if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM ujian WHERE id=$id";
    $query = mysqli_query($conn, $sql);

    if($query) {
        header('Location: beranda.php?page=jadwal-ujian');
        $conn->query("ALTER TABLE ujian AUTO_INCREMENT = 1");
    }
    else {
        die("Gagal Menghapus....");
    }
    }
    else {
    die("Akses Dilarang....");
    }
?>
?>