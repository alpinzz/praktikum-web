<?php

include 'connection/koneksi.php';

$sql = ('SELECT * FROM rooms');
$result = mysqli_query($db, $sql);
$rooms = [];
while ($data = mysqli_fetch_assoc($result)) {
    $rooms[] = $data;
}


?>

<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>
<section class="container">
    <section class="head">
        <h2>Daftar Ruangan Kampus</h2>
        <input type="search" id="filter" placeholder="Cari nama ruangan..." aria-label="Cari nama ruangan" />
    </section>
    <section>
        <table aria-label="Tabel daftar ruangan kampus">
            <thead>
                <tr>
                    <th>Nama Ruangan</th>
                    <th>Gedung</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tableBody">

                <?php foreach ($rooms as $room) : ?>
                    <tr>
                        <td><?= htmlspecialchars($room['nama_ruangan']); ?></td>
                        <td><?= htmlspecialchars($room['gedung']); ?></td>
                        <td>
                            <span class="status <?= ($room['status'] == 'Dipinjam') ? 'dipinjam' : 'tersedia'; ?>">
                                <?= $room['status']; ?>
                            </span>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </section>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="assets/js/main.js"></script>

<?php include __DIR__ . '/includes/foot.php'; ?>