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
                        <?php foreach ($data['getAllRooms'] as $room) : ?>
                            <tr>
                                <td><?= $room['nama_ruangan']; ?></td>
                                <td><?= $room['gedung']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>