<?php
// -------------------------------------------------
// Halaman Booking Ruangan
// -------------------------------------------------
require_once __DIR__ . '/config/database.php';

$message = null;
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_peminjam'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $ruanganId = (int) ($_POST['ruangan_id'] ?? 0);
    $tanggal = $_POST['tanggal_pinjam'] ?? '';
    $mulai = $_POST['waktu_mulai'] ?? '';
    $selesai = $_POST['waktu_selesai'] ?? '';
    $keperluan = trim($_POST['keperluan'] ?? '');

    if ($nama && $nim && $ruanganId && $tanggal && $mulai && $selesai && $keperluan) {
        $query = "
            INSERT INTO bookings 
                (nama_peminjam, nim, ruangan_id, tanggal_pinjam, waktu_mulai, waktu_selesai, keperluan, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Menunggu')
        ";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ssissss', $nama, $nim, $ruanganId, $tanggal, $mulai, $selesai, $keperluan);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($success) {
            $message = 'Pengajuan booking berhasil dikirim. Mohon menunggu validasi admin.';
            $messageType = 'success';
        } else {
            $message = 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.';
            $messageType = 'error';
        }
    } else {
        $message = 'Semua field wajib diisi.';
        $messageType = 'error';
    }
}

$rooms = mysqli_query($conn, "SELECT id, nama_ruangan FROM rooms ORDER BY nama_ruangan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Ruangan</title>
    <link rel="stylesheet" href="/sibora/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="section">
        <div class="container">
            <section class="card">
                <h2 class="section-title">Form Booking Ruangan</h2>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form id="bookingForm" method="POST">
                    <div>
                        <label for="nama_peminjam">Nama Peminjam</label>
                        <input type="text" id="nama_peminjam" name="nama_peminjam" required>
                    </div>
                    <div>
                        <label for="nim">NIM / NIP</label>
                        <input type="text" id="nim" name="nim" required>
                    </div>
                    <div>
                        <label for="ruangan_id">Pilih Ruangan</label>
                        <select id="ruangan_id" name="ruangan_id" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php if ($rooms && mysqli_num_rows($rooms) > 0): ?>
                                <?php while ($room = mysqli_fetch_assoc($rooms)): ?>
                                    <option value="<?php echo $room['id']; ?>">
                                        <?php echo htmlspecialchars($room['nama_ruangan']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="">Belum ada ruangan tersedia</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>
                    </div>
                    <div>
                        <label for="waktu_mulai">Waktu Mulai</label>
                        <input type="time" id="waktu_mulai" name="waktu_mulai" required>
                    </div>
                    <div>
                        <label for="waktu_selesai">Waktu Selesai</label>
                        <input type="time" id="waktu_selesai" name="waktu_selesai" required>
                    </div>
                    <div>
                        <label for="keperluan">Keperluan</label>
                        <textarea id="keperluan" name="keperluan" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Kirim Booking</button>
                </form>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/sibora/assets/js/script.js" defer></script>
</body>
</html>

