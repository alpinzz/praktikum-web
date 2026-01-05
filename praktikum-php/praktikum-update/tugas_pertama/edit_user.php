<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

</head>

<body>

    <?php

    include 'konfigurasi/koneksi.php';

    $id = $_GET['id'];

    $sql = "SELECT * FROM user WHERE id = $id";
    $result = mysqli_query($host, $sql);
    $row = mysqli_fetch_assoc($result);

    ?>

    <div class="container mt-5">
        <h2 class="mb-4">Ubah Data Mahasiswa</h2>
        <form action="proses_updatedata.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $row['nama']; ?>" required>
            </div>
            <div class="form-group">
                <label for="nama">Alamat:</label>
                <input type="text" name="alamat" id="alamat" class="form-control" value="<?php echo $row['alamat']; ?>" required>
            </div>
            <div class="form-group">
                <label for="nama">Pekerjaan:</label>
                <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" value="<?php echo $row['pekerjaan']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
            <a href="users.php" class="btn btn-secondary mt-3">Kembali</a>
        </form>
    </div>

</body>

</html>