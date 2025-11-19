<?php
    $id_siswa = $_SESSION['user']['id'];

    $cek = mysqli_query($conn, "SELECT * FROM ujian_sesi WHERE id_siswa ='$id_siswa' AND id_ujian='$id_ujian' AND status='aktif'");
    
    if(mysqli_num_rows($cek) > 0 ) {
        $sesi = mysqli_fetch_assoc($cek);
        header("Location: kerjakan-ujian.php?id=$id_ujian");
        exit;
    }

    $dursai = $ujian['durasi'] * 60;
    $start_time = date("Y-m-d H:i:s");
    $end_time = date("Y-m-d H:i:s", time() + $durasi);

    mysqli_query($conn, "INSERT INTO ujian_sesi (id_siswa, id_ujian, start_time, end_time)
    VALUES ('$id_siswa','$id_ujian','$start_time','$end_time')");
    header("Location: kerjakan-ujian.php?id=$id_ujian");
?>