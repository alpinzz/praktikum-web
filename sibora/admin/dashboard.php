<?php
// -------------------------------------------------
// Dashboard Admin
// -------------------------------------------------
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /sibora/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$totalRooms = 0;
$waitingBookings = 0;
$latestBookings = [];

$resultRooms = mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms");
if ($resultRooms) {
    $totalRooms = (int) (mysqli_fetch_assoc($resultRooms)['total'] ?? 0);
}

$resultWaiting = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Menunggu'");
if ($resultWaiting) {
    $waitingBookings = (int) (mysqli_fetch_assoc($resultWaiting)['total'] ?? 0);
}

$queryBookings = "
    SELECT b.id, b.nama_peminjam, b.nim, b.tanggal_pinjam, b.waktu_mulai, b.waktu_selesai, b.status, r.nama_ruangan
    FROM bookings b
    JOIN rooms r ON r.id = b.ruangan_id
    ORDER BY b.id DESC
    LIMIT 10
";
$latestResult = mysqli_query($conn, $queryBookings);
if ($latestResult) {
    while ($row = mysqli_fetch_assoc($latestResult)) {
        $latestBookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="/sibora/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="section">
        <div class="container">
            <header style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                <div>
                    <h1>Dashboard Admin</h1>
                    <p>Halo, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>.</p>
                </div>
                <a class="btn btn-outline" href="/sibora/admin/validasi.php">Validasi Booking</a>
            </header>

            <section class="grid grid-3" style="margin:2rem 0;">
                <div class="stat-card">
                    <p class="stat-label">Total Ruangan</p>
                    <p class="stat-value"><?php echo $totalRooms; ?></p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Booking Menunggu</p>
                    <p class="stat-value"><?php echo $waitingBookings; ?></p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Total Booking</p>
                    <p class="stat-value">
                        <?php
                        $resultBookings = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings");
                        echo (int) ($resultBookings ? mysqli_fetch_assoc($resultBookings)['total'] : 0);
                        ?>
                    </p>
                </div>
            </section>

            <section class="card">
                <h2 class="section-title">Booking Terbaru</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Peminjam</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($latestBookings)): ?>
                                <?php foreach ($latestBookings as $booking): ?>
                                    <?php
                                        if ($booking['status'] === 'Diterima') {
                                            $statusClass = 'status available';
                                        } elseif ($booking['status'] === 'Ditolak') {
                                            $statusClass = 'status booked';
                                        } else {
                                            $statusClass = 'status pending';
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($booking['nama_peminjam']); ?><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($booking['nim']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($booking['nama_ruangan']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['tanggal_pinjam']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['waktu_mulai'] . ' - ' . $booking['waktu_selesai']); ?></td>
                                        <td><span class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($booking['status']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">Belum ada data booking.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="/sibora/assets/js/script.js" defer></script>
</body>
</html>

