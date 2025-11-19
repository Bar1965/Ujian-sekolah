<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mapel = $_POST['id_mapel'];
    $nama_mapel = $_POST['nama_mapel'];
    $id_guru = $_POST['id_guru'];

    $insert = mysqli_query($conn, "INSERT INTO mapel (id_mapel, nama_mapel, id_guru) VALUES ('$id_mapel','$nama_mapel', '$id_guru')");

    if ($insert) {
        header("Location: mapel.php?success=1");
    } else {
        header("Location: mapel.php?error=1");
    }
}
?>
