<?php

$number = [
    [1, 2, 3], 
    [4, 5, 6], 
    [7, 8, 9]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .kotak {
            width: 50px;
            height: 50px;
            background-color: lightblue;
            line-height: 50px;
            margin: 3px;
            float: left;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php foreach($number as $num) : ?>
        <?php foreach($num as $n) : ?>
        <div class="kotak"><?php echo $n ?></div>
        <?php endforeach ?>
    <?php endforeach ?>
</body>
</html>