<?php
include 'konfigurasi/koneksi.php';

session_start();

if (isset($_SESSION['message'])) {
    echo "<p style='color: white; background-color: blue;'>" . $_SESSION['message'] . "</p>";
    unset($_SESSION['message']);
}

$sql = "SELECT * FROM user";

$result = mysqli_query($host, $sql);
$no = 1;


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
</head>

<body>
    <table>
        <tr>
            <td>No</td>
            <td>Nama</td>
            <td>Alamat</td>
            <td>Pekerjaan</td>
            <td>Aksi</td>
        </tr>
        <?php if (mysqli_num_rows($result) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>

            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</body>

</html>