<?php
// -------------------------------------------------
// Halaman Beranda
// -------------------------------------------------
require_once __DIR__ . '/config/database.php';

/**
 * Helper function untuk mendapatkan status ketersediaan ruangan hari ini.
 */
function getRoomStatus(mysqli $conn, int $roomId, string $roomStatus = 'Tersedia'): string
{
    if ($roomStatus === 'Dipakai') {
        return 'Dipakai';
    }
    $query = "
        SELECT COUNT(*) AS total 
        FROM bookings 
        WHERE ruangan_id = ? 
          AND CURDATE() = tanggal_pinjam 
          AND status = 'Diterima'
    ";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $roomId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return ($row['total'] ?? 0) > 0 ? 'Dipakai' : 'Tersedia';
}

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY nama_ruangan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Ruangan Kampus</title>
    <link rel="stylesheet" href="/sibora/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <header class="hero">
        <div class="container">
            <h1>Sistem Booking Ruangan Kampus</h1>
            <p>Kelola kebutuhan ruang rapat, kelas, ataupun kegiatan kampus dengan cepat dan mudah.</p>
        </div>
    </header>

    <main class="section">
        <div class="container">
            <section class="card">
                <h2 class="section-title">Status Ruangan Hari Ini</h2>
                <div class="table-responsive">
                    <table class="table-ruangan">
                        <thead>
                            <tr>
                                <th>Nama Ruangan</th>
                                <th>Gedung</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rooms && mysqli_num_rows($rooms) > 0): ?>
                                <?php while ($room = mysqli_fetch_assoc($rooms)): ?>
                                    <?php 
                                        $status = getRoomStatus($conn, (int) $room['id'], $room['status'] ?? 'Tersedia');
                                        $badgeClass = $status === 'Dipakai' ? 'status booked' : 'status available';
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($room['nama_ruangan']); ?></td>
                                        <td><?php echo htmlspecialchars($room['gedung']); ?></td>
                                        <td>
                                            <span class="<?php echo $badgeClass; ?>">
                                                <?php echo $status === 'Dipakai' ? 'Dipakai' : 'Tersedia'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3">Belum ada data ruangan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/sibora/assets/js/script.js" defer></script>
</body>
</html>
