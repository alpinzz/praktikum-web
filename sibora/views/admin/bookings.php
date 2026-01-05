<?php
require_once __DIR__ . '/../layout/header.php';
$pageTitle = 'Validasi Booking';

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success']);
unset($_SESSION['error']);
?>

<section class="section">
    <div class="container">
        <h2 class="section-title">Validasi Booking</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>NIM</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada booking</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $index => $booking): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_peminjam']); ?></td>
                                <td><?php echo htmlspecialchars($booking['nim']); ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_ruangan'] . ' - ' . $booking['gedung']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                <td><?php echo date('H:i', strtotime($booking['jam_mulai'])) . ' - ' . date('H:i', strtotime($booking['jam_selesai'])); ?></td>
                                <td><?php echo htmlspecialchars($booking['keperluan']); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $booking['status'] === 'approved' ? 'success' : 
                                            ($booking['status'] === 'rejected' ? 'danger' : 'warning'); 
                                    ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <form method="POST" action="/sibora/admin/validasi.php" style="display: inline;">
                                            <input type="hidden" name="update_status" value="1">
                                            <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Terima</button>
                                        </form>
                                        <form method="POST" action="/sibora/admin/validasi.php" style="display: inline;">
                                            <input type="hidden" name="update_status" value="1">
                                            <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

