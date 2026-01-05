<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
</head>

<body>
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

    <table border="1">
        <tr>
            <td>No</td>
            <td>Nama</td>
            <td>Alamat</td>
            <td>Pekerjaan</td>
            <td>Aksi</td>
        </tr>

        <?php
        if (mysqli_num_rows($result)) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['alamat'] . "</td>";
                echo "<td>" . $row['pekerjaan'] . "</td>";
                echo "<td> <a href='edit_user.php?id=" . $row['id'] . "'>Edit</a> | <a href='hapus_user.php?id=" . $row["id"] . "' onclick=\"return confirm('Yakin ingin hapus data?') \">Hapus</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr>";
            echo "<td colspan='4'><span style='color: red;'>Tidak ditemukan data</span></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>