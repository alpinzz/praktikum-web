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

    <ul>
        <?php foreach($mahasiswa as $mhs) : ?>
            <li>
                <a href="latihan2.php?nama=<?php echo $mhs["nama"] ?>&nim=<?php echo $mhs["nim"] ?>&prodi=<?php echo $mhs["prodi"] ?>"><?php echo $mhs["nama"] ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>