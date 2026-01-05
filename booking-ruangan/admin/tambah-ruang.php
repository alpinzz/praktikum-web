<?php

include '../connection/koneksi.php';
include '../controller/query.php';
include '../auth/auth.php';

$nameErr = $placeErr = "";
$name = $place = "";
if (isset($_POST['save'])) {


    if (empty($_POST['name'])) {
        $nameErr = "Nama ruangan wajib diisi";
    } else {
        $name = $_POST['name'];
    }

    if (empty($_POST['place'])) {
        $placeErr = "Lokasi ruangan wajib diisi";
    } else {
        $place = $_POST['place'];
    }

    if ($nameErr === "" || $placeErr === "") {
        insert("INSERT INTO rooms (nama_ruangan, gedung) VALUES ('$name', '$place')");
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/style/admin.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php include __DIR__ . '/../includes/admin-navbar.php' ?>

    <main>
        <section class="content">
            <div class="message">
                <h1>Tambah Ruangan</h1>
            </div>

            <div class="container">
                <div class="title">
                    <h3>Tambah Ruangan</h3>
                </div>
                <div class="form">

                    <form action="" method="POST">
                        <label for="name">Ruangan</label>
                        <span class="error" style="color: red; display: block; font-size: 12px;"><?= $nameErr ?></span>
                        <input type="text" name="name" id="name" autocomplete="off" autofocus>
                        <label for="place">Gedung</label>
                        <span class="error" style="color: red; display: block; font-size: 12px;"><?= $placeErr ?></span>
                        <input type="text" name="place" id="place" autocomplete="off">
                        <button type="submit" name="save">Simpan</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
</body>

</html>