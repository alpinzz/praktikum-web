<?php
require 'connection/database.php';
require 'query/query.php';

$products = query("SELECT * FROM products");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <h1>Daftar Product</h1>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach($products as $product) : ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= $product["nama"] ?></td>
            <td><?= $product["harga"] ?></td>
            <td><?= $product["gambar"] ?></td>
            <td>
                <a href="">Edit</a> |
                <a href="">Hapus</a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>