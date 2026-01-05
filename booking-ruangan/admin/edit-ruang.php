<?php
include '../connection/koneksi.php';
include '../controller/query.php';
include '../auth/auth.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Error: Data tidak ditemukan");
}

$data = edit("SELECT * FROM rooms WHERE id='$id'");

if (!$data) {
    die("Error: Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ruang</title>

    <link rel="stylesheet" href="../assets/style/admin.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <?php include __DIR__ . '/../includes/admin-navbar.php' ?>


    <section class="content">
        <div class="message">
            <h1>Edit Ruangan</h1>
        </div>

        <div class="container">
            <div class="title">
                <h3>Tambah Ruangan</h3>
            </div>
            <div class="form">

                <form action="../controller/update-ruang.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <label for="name">Ruangan</label>
                    <input type="text" name="name" id="name" autocomplete="off" autofocus value="<?= htmlspecialchars(isset($data['nama_ruangan'])) ? $data['nama_ruangan'] : ''; ?>">
                    <label for=" place">Gedung</label>
                    <input type="text" name="place" id="place" autocomplete="off" value="<?= htmlspecialchars(isset($data['gedung'])) ? $data['gedung'] : ''; ?>">
                    <button type=" submit" name="save">Simpan</button>
                    <a href="../admin/daftar-ruangan.php">Batal</a>
                </form>
            </div>
        </div>
    </section>

</body>

</html>