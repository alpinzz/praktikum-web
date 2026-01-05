<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Tambah Data</title>
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Tambah Data</h2>
        <form action="proses_tambahdata.php" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" autofocus autocomplete="off" placeholder="Masukkan nama anda..." required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address" rows="6" required></textarea>
            </div>
            <div class="mb-3">
                <label for="job" class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" id="job" name="job" required>
            </div>
            <button type="submit" name="save" class="btn btn-success">Simpan</button>
            <!-- <button type="button" class="btn btn-danger">Kembali</button> -->
            <a href="user.php" class="btn btn-info">Kembali</a>
        </form>
    </div>
</body>

</html>