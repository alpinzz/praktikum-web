<?php
// -------------------------------------------------
// Halaman Validasi Booking
// -------------------------------------------------
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /sibora/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $bookingId = (int) $_GET['id'];

    if (in_array($action, ['Diterima', 'Ditolak'], true) && $bookingId > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $action, $bookingId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: /sibora/admin/validasi.php');
    exit;
}

$query = "
    SELECT b.id, b.nama_peminjam, b.nim, b.tanggal_pinjam, b.waktu_mulai, b.waktu_selesai,
           b.keperluan, r.nama_ruangan
    FROM bookings b
    JOIN rooms r ON r.id = b.ruangan_id
    WHERE b.status = 'Menunggu'
    ORDER BY b.tanggal_pinjam ASC, b.waktu_mulai ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Booking</title>
    <link rel="stylesheet" href="/sibora/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="section">
        <div class="container">
            <header style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                <div>
                    <h1>Validasi Booking</h1>
                    <p>Setujui atau tolak pengajuan booking yang masuk.</p>
                </div>
                <a class="btn btn-outline" href="/sibora/admin/dashboard.php">Kembali ke Dashboard</a>
            </header>

            <section class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Keperluan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php while ($booking = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($booking['nama_peminjam']); ?><br>
                                            <small><?php echo htmlspecialchars($booking['nim']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($booking['nama_ruangan']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['tanggal_pinjam']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['waktu_mulai'] . ' - ' . $booking['waktu_selesai']); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($booking['keperluan'])); ?></td>
                                        <td>
                                            <a class="btn btn-primary" style="margin-right:0.5rem;"
                                               href="/sibora/admin/validasi.php?action=Diterima&id=<?php echo $booking['id']; ?>">Terima</a>
                                            <a class="btn btn-outline" 
                                               href="/sibora/admin/validasi.php?action=Ditolak&id=<?php echo $booking['id']; ?>">Tolak</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">Tidak ada booking yang menunggu validasi.</td>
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

