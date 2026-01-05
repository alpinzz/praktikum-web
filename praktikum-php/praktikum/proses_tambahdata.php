<?php

include 'koneksi.php';

session_start();

$name = $_POST['name'];
$address = $_POST['address'];
$job = $_POST['job'];

$sql = "INSERT INTO user (nama, alamat, pekerjaan) VALUES ('$name', '$address', '$job')";
if (mysqli_query($host, $sql)) {
    $_SESSION['message'] = "Data berhasil ditambahkan";
    header('Location: user.php');
}
