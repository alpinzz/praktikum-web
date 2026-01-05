<?php

include '../controller/query.php';

if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $nama_ruangan = $_POST['name'];
    $gedung = $_POST['place'];

    $query = "UPDATE rooms SET nama_ruangan = '$nama_ruangan', gedung = '$gedung' WHERE id = '$id'";

    if (update($query) > 0) {
        header('Location: ../admin/daftar-ruangan.php');
        exit;
    } else {
        echo "<script>
            alert('Update gagal');
            window.location.href = '../admin/daftar-ruangan.php';
        </script>";
    }
}
