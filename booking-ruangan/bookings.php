<?php
include 'connection/koneksi.php';
$query = "SELECT id, nama_ruangan FROM rooms ORDER BY nama_ruangan ASC";
$rooms = mysqli_query($db, $query);

?>

<?php include __DIR__ . '/includes/header.php'; ?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<section class="container">
    <h2>Form Booking Ruangan</h2>
    <form method="post" action="controller/proses-booking.php">
        <label for="nama">Nama Peminjam</label>
        <input type="text" name="nama" id="nama" required autofocus autocomplete="off">

        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" required>

        <label for="ruangan">Pilih Ruangan</label>
        <select name="ruangan" id="ruangan" required>
            <option value="">-- Pilih Ruangan --</option>
            <?php if ($rooms && mysqli_num_rows($rooms) > 0) : ?>
                <?php while ($room = mysqli_fetch_assoc($rooms)) : ?>
                    <option value="<?= $room['id']; ?>">
                        <?= htmlspecialchars($room['nama_ruangan']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" required>

        <label for="waktu_mulai">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" id="waktu_mulai" required>

        <label for="waktu_selesai">Waktu Selesai</label>
        <input type="time" name="waktu_selesai" id="waktu_selesai" required>

        <label for="keperluan">Keperluan</label>
        <textarea name="keperluan" id="keperluan" rows="3" required></textarea>

        <button type="submit" name="submit">Kirim Booking</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php include __DIR__ . '/includes/foot.php'; ?>