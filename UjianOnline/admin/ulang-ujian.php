<?php
include '../db.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM hasil_ujian WHERE id_hasil=$id";
    $query = mysqli_query($conn, $sql);

    if($query) {
        header('Location: beranda.php?page=ujian-siswa');
        $conn->query("ALTER TABLE hasil_ujian AUTO_INCREMENT = 1");
    }
    else {
        die("Gagal Menghapus....");
    }
}
else {
    die("Akses Dilarang....");
}
?>