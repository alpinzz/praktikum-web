<?php

include '../connection/koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'] ?? '';
    $ruangan = $_POST['ruangan'] ?? 0;
    $aduan = $_POST['aduan'] ?? '';

    if ($nama && $ruangan && $aduan) {
        $query = "INSERT INTO report (nama, id_ruangan, aduan) VALUES ('$nama', '$ruangan', '$aduan')";

        mysqli_query($db, $query);

        header('Location: ../aduan.php');
    }
}
