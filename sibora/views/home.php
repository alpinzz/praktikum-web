<?php
require_once __DIR__ . '/layout/header.php';
$pageTitle = 'Beranda - Booking Ruangan Kampus';

require_once __DIR__ . '/../config/database.php';

/**
 * Ambil seluruh ruangan beserta status ketersediaannya untuk hari ini.
 */
$rooms = [];
$queryRooms = mysqli_query($conn, "SELECT id, nama_ruangan, gedung, status FROM rooms ORDER BY nama_ruangan ASC");

if ($queryRooms) {
    while ($room = mysqli_fetch_assoc($queryRooms)) {
        if (($room['status'] ?? 'Tersedia') === 'Dipakai') {
            $rooms[] = $room;
            continue;
        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS total FROM bookings 
             WHERE ruangan_id = ? AND CURDATE() = tanggal_pinjam AND status = 'Diterima'"
        );
        mysqli_stmt_bind_param($stmt, 'i', $room['id']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $statusRow = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        $room['status'] = ($statusRow['total'] ?? 0) > 0 ? 'Dipakai' : 'Tersedia';
        $rooms[] = $room;
    }
}
?>

<section class="hero">
    <div class="container">
        <h1 class="hero-title">Sistem Booking Ruangan Kampus</h1>
        <p class="hero-subtitle">Mudah, Cepat, dan Terpercaya untuk Memesan Ruangan Kampus Anda</p>
        <a href="/sibora/booking.php" class="btn btn-primary btn-large">Booking Sekarang</a>
    </div>
</section>

<section class="rooms-section">
    <div class="container">
        <h2 class="section-title">Daftar Ruangan</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ruangan</th>
                        <th>Gedung</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rooms)): ?>
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada ruangan tersedia</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rooms as $index => $room): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($room['nama_ruangan']); ?></td>
                                <td><?php echo htmlspecialchars($room['gedung']); ?></td>
                                <td>
                                    <span class="badge <?php echo $room['status'] === 'Tersedia' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo htmlspecialchars($room['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>

