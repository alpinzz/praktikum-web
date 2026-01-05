<?php
$hostname = "localhost";
$username = "root";
$password = "";
$host = mysqli_connect($hostname, $username, $password);

// if ($host) {
//     echo "Koneksi host berhasil <br>";
// } else {
//     echo "Koneksi host gagal <br>";
// }

$db = mysqli_select_db($host, "praktikum");

// if ($db) {
//     echo "Koneksi database berhasil <br>";
// } else {
//     echo "Koneksi database gagal <br>";
// }