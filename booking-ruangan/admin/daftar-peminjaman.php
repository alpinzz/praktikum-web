<?php


include '../connection/koneksi.php';
include '../controller/query.php';
include '../auth/auth.php';

$bookings = index('SELECT b.id, b.nama_peminjam, b.nim, b.tanggal_pinjam, b.waktu_mulai, b.waktu_selesai, b.keperluan, b.status, r.nama_ruangan, r.gedung FROM bookings b JOIN rooms r ON r.id = b.id_ruangan');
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
                <h1>Daftar Peminjaman</h1>
            </div>

            <div class="container">
                <div class="title">
                    <h3>Daftar Peminjaman</h3>
                </div>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ruangan</th>
                                <th>Gedung</th>
                                <th>Nama Peminjam</th>
                                <th>Waktu</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($bookings as $booking) : ?>
                                <tr>
                                    <td><?= $i; ?></td>
                                    <td><?= htmlspecialchars($booking['nama_ruangan']); ?></td>
                                    <td><?= htmlspecialchars($booking['gedung']); ?></td>
                                    <td><?= htmlspecialchars($booking['nama_peminjam']); ?></td>
                                    <td><?= date('H:i', strtotime($booking['waktu_mulai'])); ?> - <?= date('H:i', strtotime($booking['waktu_selesai'])); ?></td>
                                    <td><?= htmlspecialchars($booking['keperluan']); ?></td>
                                    <td>
                                        <span class="status  <?= ($booking['status'] == 'Diterima') ? 'diterima' : 'ditolak'; ?>"><?= $booking['status']; ?></span>
                                    </td>
                                    <td>
                                        <a href="../controller/hapus_peminjaman.php?id= <?= $booking['id']; ?>"><i class="fa-solid fa-trash"></i></a>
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