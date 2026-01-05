<?php

include 'koneksi.php';
session_start();

if (isset($_SESSION['message'])) {
    echo "<p style='color: white; background-color: blue;'>" . $_SESSION['message'] . "</p>";
    unset($_SESSION['message']);
}

$sql = "SELECT * FROM penduduk";
$result = mysqli_query($host, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penduduk List</title>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        .title {
            width: 400px;
            text-align: center;
            margin: auto;
        }

        table {
            border-collapse: collapse;
            margin: auto;
        }

        th {
            padding: 5px 20px;
            text-align: center;
            background-color: orange;
        }

        td:first-child {
            text-align: center;
        }

        td:nth-child(3) {
            text-align: end;
        }

        td:nth-child(4) {
            text-align: end;
        }

        td:nth-child(5) {
            text-align: end;
        }

        td:last-child {
            text-align: center;
        }

        td a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <section class="title">
        <h3>JUMLAH PENDUDUK PER KECAMATAN PER TANGGAL 31 DESEMBER 2025</h3>
    </section>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Kecamatan</th>
                <th>Laki-laki</th>
                <th>Perempuan</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($data = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['kecamatan']; ?></td>
                        <td><?= $data['laki_laki']; ?></td>
                        <td><?= $data['perempuan']; ?></td>
                        <td><?= $data['total']; ?></td>
                        <td>
                            <a href="edit_penduduk.php?id=<?= $data['id']; ?>">Edit</a>

                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>