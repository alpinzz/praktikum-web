<?php

include 'connection/koneksi.php';

$sql = "SELECT id, nama_ruangan FROM rooms";
$ruangan = mysqli_query($db, $sql);

$Filterruangan = $_GET['ruangan'] ?? '';


$query = "SELECT b.*, r.nama_ruangan FROM bookings b JOIN rooms r ON r.id = b.id_ruangan";

if (!empty($Filterruangan)) {
    $query .= " WHERE b.id_ruangan = '$Filterruangan'";
}

$query .= " ORDER BY b.tanggal_pinjam DESC";

$agenda = mysqli_query($db, $query);

?>


<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>


<section class="agenda-section">

    <form method="GET" class="filter-options">
        <h2>Agenda Ruangan</h2>
        <div>
            <label for="ruangan">Pilih Ruangan:</label>
            <select name="ruangan" id="ruangan" onchange="this.form.submit()">
                <option value="">-- Pilih Ruangan --</option>
                <?php while ($data = mysqli_fetch_assoc($ruangan)) : ?>
                    <option value="<?= $data['id']; ?>">
                        <?= ($Filterruangan == $data['id']) ? 'selected' : ''; ?>
                        <?= htmlspecialchars($data['nama_ruangan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ruangan</th>
                <th>Tanggal</th>
                <th>Peminjam</th>
                <th>Waktu</th>
                <th>Kegiatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($agenda) == 0) : ?>
                <tr>
                    <td colspan="6">Agenda tidak ditemukan</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php while ($agendaRuangan = mysqli_fetch_assoc($agenda)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($agendaRuangan['nama_ruangan']); ?></td>
                        <td><?= htmlspecialchars($agendaRuangan['tanggal_pinjam']); ?></td>
                        <td><?= htmlspecialchars($agendaRuangan['nama_peminjam']); ?></td>
                        <td><?= date('H:i', strtotime($agendaRuangan['waktu_mulai'])) ?> - <?= date('H:i', strtotime($agendaRuangan['waktu_selesai'])) ?> WIB</td>
                        <td><?= htmlspecialchars($agendaRuangan['keperluan']); ?></td>
                        <td><?= $agendaRuangan['status']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>

        </tbody>
    </table>
</section>


<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>