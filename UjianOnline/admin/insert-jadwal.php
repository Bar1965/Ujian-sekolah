<?php
    include '../db.php';
    session_start();

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
        header("Locatio: ../login.php");
        exit;
    }

    function generateToken($length = 6) {
        return strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789'), 0, $length));
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $judul = $_POST['judul_ujian'];
        $id_mapel = intval($_POST['id_mapel']);
        $tanggal = $_POST['tanggal_ujian'];
        $waktu = $_POST['waktu_mulai'];
        $durasi = intval($_POST['durasi']);
        $kelas = $_POST['kelas'];
        $status = $_POST['status'];
        $token = generateToken();

        $query = "INSERT INTO ujian (judul_ujian, id_mapel, tanggal_ujian, waktu_mulai, durasi, kelas ,status, token)
        VALUES ('$judul','$id_mapel','$tanggal','$waktu','$durasi', '$kelas','$status','$token')";
        
        if(mysqli_query($conn, $query)) {
            echo "Jadwal Berhasil Ditambahkan";
        }
        else {
            echo "error:" . mysqli_error($conn);
        }
    }
?>