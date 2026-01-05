<?php

include '../controller/query.php';

$id = $_GET['id'];

$query = "DELETE FROM report WHERE id = '$id'";

if (delete($query) > 0) {
    header('Location: ../admin/aduan.php');
    exit;
} else {
    echo "<script>
            alert('Hapus gagal');
            window.location.href = '../admin/aduan.php';
        </script>";
}
