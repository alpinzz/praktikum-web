<?php
include '../connection/koneksi.php';
include '../controller/query.php';
include '../auth/auth.php';

$reports = index("SELECT report.id, report.nama, rooms.nama_ruangan, report.aduan FROM report JOIN rooms ON rooms.id = report.id_ruangan");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>Aduan</title>
</head>

<body>
    <?php include __DIR__ . '/../includes/admin-navbar.php' ?>

    <main>
        <section class="content">
            <div class="message">
                <h1>Daftar Aduan</h1>
            </div>

            <div class="container">
                <div class="title">
                    <h3>Daftar Aduan</h3>
                </div>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Ruangan</th>
                                <th>Aduan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($reports as $report) : ?>
                                <tr>
                                    <td><?= $i; ?></td>
                                    <td><?= htmlspecialchars($report['nama']); ?></td>
                                    <td><?= htmlspecialchars($report['nama_ruangan']); ?></td>
                                    <td><?= htmlspecialchars($report['aduan']); ?></td>
                                    <td>
                                        <a href="../controller/hapus-aduan.php?id= <?= $report['id']; ?>"><i class="fa-solid fa-trash"></i></a>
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