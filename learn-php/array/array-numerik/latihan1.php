<?php

// Membuat array

// 1.Cara lama
$days = array("senin", "selasa", "rabu");

// 2.Cara baru
$months = ["Januari", "Februari", "Maret"];

// Value array bisa memiliki tipe data yang berbeda
$arr = ["halo", 2, true];

// Menampilkan isi array
// var_dump() || print_r()
// var_dump($arr);

// Menampilkan 1 element array dapat menggunakan echo
// echo $days[0];

// Menambahkan elemen baru pada array
$days[] = "Kamis";
var_dump($days);

?>