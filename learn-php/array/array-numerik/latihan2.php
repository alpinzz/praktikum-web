<?php

// Menampilkan isi array dengan looping
$number = [1, 2, 6, 9, 0, 4, 8, 5];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        div {
            width: 50px;
            height: 50px;
            background-color: lightblue;
            text-align: center;
            line-height: 50px;
            float: left;
            margin: 3px;
        }
    </style>
</head>
<body>
    <!-- <?php for ($i = 0; $i < count($number); $i++) { ?>
        <div><?php echo $number[$i] ?></div>
    <?php } ?> -->


    <?php foreach($number as $num) : ?>
        <div><?php echo $num ?></div>
    <?php endforeach ?>
</body>
</html>