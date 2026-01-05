<?php

include '../controller/query.php';

$id = $_GET['id'];

$query = "DELETE FROM bookings WHERE id = '$id'";

if (delete($query) > 0) {
    header('Location: ../admin/daftar-peminjaman.php');
    exit;
} else {
    echo "<script>
            alert('Hapus gagal');
            window.location.href = '../admin/daftar-peminjaman.php';
        </script>";
}
