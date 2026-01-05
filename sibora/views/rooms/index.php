<?php
require_once __DIR__ . '/../layout/header.php';
$pageTitle = 'Daftar Ruangan';

$availabilityResults = $_SESSION['availability_results'] ?? null;
$checkDate = $_SESSION['check_date'] ?? '';
$checkTimeStart = $_SESSION['check_time_start'] ?? '';
$checkTimeEnd = $_SESSION['check_time_end'] ?? '';

unset($_SESSION['availability_results']);
unset($_SESSION['check_date']);
unset($_SESSION['check_time_start']);
unset($_SESSION['check_time_end']);
?>

<section class="section">
    <div class="container">
        <h2 class="section-title">Daftar Ruangan</h2>
        
        <div class="card">
            <h3>Cek Ketersediaan Ruangan</h3>
            <form method="POST" action="/sibora/daftar_ruangan.php" class="form">
                <input type="hidden" name="check_availability" value="1">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo $checkDate; ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="jam_mulai">Jam Mulai</label>
                        <input type="time" id="jam_mulai" name="jam_mulai" value="<?php echo $checkTimeStart; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="jam_selesai">Jam Selesai</label>
                        <input type="time" id="jam_selesai" name="jam_selesai" value="<?php echo $checkTimeEnd; ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Cek Ketersediaan</button>
            </form>
        </div>

        <div class="table-responsive" style="margin-top: 2rem;">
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
                        <?php 
                        $displayRooms = $availabilityResults ?? $rooms;
                        foreach ($displayRooms as $index => $room): 
                            $status = $availabilityResults ? $room['status'] : $room['status'];
                        ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($room['nama_ruangan']); ?></td>
                                <td><?php echo htmlspecialchars($room['gedung']); ?></td>
                                <td>
                                    <span class="badge <?php echo $status === 'Tersedia' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo htmlspecialchars($status); ?>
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

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

