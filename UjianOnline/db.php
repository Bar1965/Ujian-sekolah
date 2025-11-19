<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "ujian";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if(!$conn) {
        die ("Gagal Terhubung dengan Database: ". mysqli_connect_error());
    }
?>