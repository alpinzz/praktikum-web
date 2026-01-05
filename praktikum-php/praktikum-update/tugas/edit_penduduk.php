<?php

include 'koneksi.php';
session_start();

$id = $_GET['id'];
$sql = "SELECT * FROM penduduk WHERE id = $id";
$result = mysqli_query($host, $sql);

$data = mysqli_fetch_assoc($result);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>Update Penduduk</title>
</head>

<body>
    <div class="container mt-4">
        <h2 class="mb-4">Ubah Data Penduduk</h2>

        <form action="proses_update_penduduk.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">
            <div class="form-group mb-3">
                <label for="kecamatan">Kecamatan</label>
                <input type="text" name="kecamatan" id="kecamatan" class="form-control" value="<?= $data['kecamatan']; ?>" required autofocus>
            </div>
            <div class="form-group mb-3">
                <label for="laki-laki">Laki-laki</label>
                <input type="text" name="laki-laki" id="laki-laki" class="form-control" value="<?= $data['laki_laki']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="perempuan">Perempuan</label>
                <input type="text" name="perempuan" id="perempuan" class="form-control" value="<?= $data['perempuan']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="total">Total</label>
                <input type="text" name="total" id="total" class="form-control" value="<?= $data['total']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="penduduk.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>