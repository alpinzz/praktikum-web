<?php 


// echo date("l")

// echo time();

// echo date("d M Y", time() + 60 * 60 * 12 * 100);

// mktime()
// memiliki 6 parameter
// jam, menit, detik, bulan, tanggal, tahun

echo date("l", mktime(0,0,0,11,17,2005));

?>