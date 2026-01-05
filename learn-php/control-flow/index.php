<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .warna {
            background-color: lightblue;
        }
    </style>
</head>
<body>
    <table border="1">
    <?php for($i = 1; $i <= 3; $i++) { ?>
        <?php if($i % 2 == 1) : ?>
            <tr class="warna">
        <?php else : ?>
            <tr>
        <?php endif ?>
        
            <?php for($j = 1; $j <= 5; $j++) { ?>
                <td>
                    <?php echo "$i, $j"; ?>
                </td>
            <?php }; ?>
        </tr>
    <?php }'' ?>
    </table>
</body>
</html>