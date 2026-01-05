<?php

include 'koneksi.php';

session_start();

$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$laki_laki = $_POST['laki-laki'];
$perempuan = $_POST['perempuan'];
$total = $_POST['total'];

$sql = "UPDATE penduduk SET kecamatan='$kecamatan', laki_laki='$laki_laki', total='$total' WHERE id = '$id'";

if (mysqli_query($host, $sql)) {
    $_SESSION['message'] = "Data berhasil diupdate";
    header('Location: penduduk.php');
}
