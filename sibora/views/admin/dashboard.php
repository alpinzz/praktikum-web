<?php
require_once __DIR__ . '/../layout/header.php';
$pageTitle = 'Dashboard Admin';
?>

<section class="section">
    <div class="container">
        <h2 class="section-title">Dashboard Admin</h2>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3><?php echo count($rooms); ?></h3>
                <p>Total Ruangan</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count($bookings); ?></h3>
                <p>Total Booking</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'pending')); ?></h3>
                <p>Pending</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'approved')); ?></h3>
                <p>Approved</p>
            </div>
        </div>

        <div class="card" style="margin-top: 2rem;">
            <h3>Quick Actions</h3>
            <div class="button-group">
                <a href="/sibora/admin/dashboard.php" class="btn btn-primary">Manajemen Ruangan</a>
                <a href="/sibora/admin/validasi.php" class="btn btn-primary">Validasi Booking</a>
            </div>
        </div>

        <div class="card" style="margin-top: 2rem;">
            <h3>Booking Terbaru</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada booking</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach (array_slice($bookings, 0, 5) as $index => $booking): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_peminjam']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['nama_ruangan']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($booking['jam_mulai'])) . ' - ' . date('H:i', strtotime($booking['jam_selesai'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $booking['status'] === 'approved' ? 'success' : 
                                                ($booking['status'] === 'rejected' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

