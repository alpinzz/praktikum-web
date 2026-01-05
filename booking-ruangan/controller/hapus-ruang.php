<?php

include '../controller/query.php';

$id = $_GET['id'];

$query = "DELETE FROM rooms WHERE id = '$id'";

if (delete($query) > 0) {
    header('Location: ../admin/daftar-ruangan.php');
    exit;
} else {
    echo "<script>
            alert('Hapus gagal');
            window.location.href = '../admin/daftar-ruangan.php';
        </script>";
}
