<?php

$mahasiswa = [
    [
        "nama" => "Alfin",
        "nim" => "242520001",
        "prodi" => "Teknologi Informasi"
    ],
    [
        "nama" => "Jokowi",
        "nim" => "242310002",
        "prodi" => "Teknik Nuklir"
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <?php foreach($mahasiswa as $mhs) : ?>
        <ul>
            <li>Nama: <?php echo $mhs["nama"] ?></li>
            <li>NIM: <?php echo $mhs["nim"] ?></li>
            <li>Prodi: <?php echo $mhs["prodi"] ?></li>
        </ul>
    <?php endforeach; ?>
    
</body>
</html>