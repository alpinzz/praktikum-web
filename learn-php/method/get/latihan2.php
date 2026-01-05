<?php

if (!isset($_GET["nama"])) {
    header("Location: latihan1.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>

    <ul>
        <li><?php echo $_GET["nama"] ?></li>
        <li><?php echo $_GET["nim"] ?></li>
        <li><?php echo $_GET["prodi"] ?></li>
    </ul>
</body>
</html>