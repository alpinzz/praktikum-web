<?php 

// Connection database
$db = mysqli_connect("localhost", "root", "", "latihan");

// Query data from database
$result = mysqli_query($db, "SELECT * FROM products");

// Fetch data from object result
// mysqli_fetch_row() => array numeric
// mysqli_fetch_assoc() => array associative
// mysqli_fetch_array() => array numeric and associative || double data
// mysqli_fetch_object() => object

// while ($data = mysqli_fetch_assoc($result)) {
//     var_dump($data);
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }
        table {
            border-collapse: collapse;
        }
        th, td {
            padding: 5px 20px;
            text-align: center;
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
        <?php while($data = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= $data["nama"]; ?></td>
            <td><?= $data["harga"]; ?></td>
            <td>
                <img src="" alt="foto">
            </td>
            <td>
                <a href="">Edit</a> |
                <a href="">Hapus</a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endwhile; ?>
    </table>
</body>
</html>