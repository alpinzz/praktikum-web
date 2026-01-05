<?php

include '../connection/koneksi.php';
include '../controller/query.php';
include '../auth/auth.php';

$rooms = index('SELECT * FROM rooms');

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
                <h1>Daftar Ruangan</h1>
            </div>

            <div class="container">
                <div class="title">
                    <h3>Daftar Ruangan</h3>
                </div>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ruangan</th>
                                <th>Gedung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($rooms as $room) : ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?= htmlspecialchars($room['nama_ruangan']) ?></td>
                                    <td><?= htmlspecialchars($room['gedung']); ?></td>
                                    <td>
                                        <a href="edit-ruang.php?id=<?= $room['id'] ?>">Edit</a> |
                                        <a href="../controller/hapus-ruang.php?id= <?= $room['id'] ?>">Hapus</a>
                                    </td>
                                </tr>
                                <?php $i++; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>

</html>