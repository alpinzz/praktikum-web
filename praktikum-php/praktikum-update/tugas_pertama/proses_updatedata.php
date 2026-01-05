<?php

include 'konfigurasi/koneksi.php';

session_start();

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$pekerjaan = $_POST['pekerjaan'];

$sql = "UPDATE user SET nama='$nama', alamat='$alamat', pekerjaan='$pekerjaan' WHERE id = $id";
if (mysqli_query($host, $sql)) {
    $_SESSION['message'] = "Data berhasil diperbarui";
    header('Location: users.php');
}
