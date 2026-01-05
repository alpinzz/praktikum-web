<main>
    <section class="content">
        <div class="message">
            <h1>Dashboard</h1>
            <p>Selamat Datang Admin</p>
        </div>

        <div class="container">
            <div class="title">
                <h3>Peminjaman Terbaru</h3>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['peminjamanTerbaru'] as $room) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $room['room']; ?></td>
                                <td><?= $room['place']; ?></td>
                                <td><?= $room['name']; ?></td>
                                <td><?= $room['time']; ?></td>
                                <td><?= $room['activity']; ?></td>
                                <td><?= $room['status']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>