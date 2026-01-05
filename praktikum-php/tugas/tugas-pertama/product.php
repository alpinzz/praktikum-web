<?php

include 'koneksi/koneksi.php';

$sql = 'SELECT * FROM products';

$result = mysqli_query($db, $sql);

mysqli_close($db);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Products</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Tabel Barang</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php $i = 1; ?>
                <?php while ($products = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $products['kode']; ?></td>
                        <td><?php echo $products['nama']; ?></td>
                        <td><?php echo $products['harga']; ?></td>
                        <td><?php echo $products['stok']; ?></td>
                    </tr>
                    <?php $i++; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>