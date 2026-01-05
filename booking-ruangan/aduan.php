<?php

include 'connection/koneksi.php';
$query = "SELECT id, nama_ruangan FROM rooms ORDER BY nama_ruangan ASC";
$rooms = mysqli_query($db, $query);

?>

<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<section class="form-container">
    <h2>Form Aduan</h2>

    <form action="controller/proses_aduan.php" method="post">
        <fieldset>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" required>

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

            <label for="aduan">Aduan</label>
            <textarea id="aduan" name="aduan" required></textarea>
        </fieldset>

        <button type="submit" name="submit">Kirim</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>