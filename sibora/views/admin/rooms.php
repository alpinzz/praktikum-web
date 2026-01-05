<?php
require_once __DIR__ . '/../layout/header.php';
$pageTitle = 'Manajemen Ruangan';

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success']);
unset($_SESSION['error']);
?>

<section class="section">
    <div class="container">
        <h2 class="section-title">Manajemen Ruangan</h2>
        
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

        <div class="card">
            <h3>Tambah Ruangan Baru</h3>
            <form method="POST" action="<?php echo Config::url('page=admin_rooms'); ?>" class="form">
                <input type="hidden" name="action" value="create">
                <div class="form-group">
                    <label for="nama_ruangan">Nama Ruangan *</label>
                    <input type="text" id="nama_ruangan" name="nama_ruangan" required>
                </div>
                <div class="form-group">
                    <label for="gedung">Gedung *</label>
                    <input type="text" id="gedung" name="gedung" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Ruangan</button>
            </form>
        </div>

        <div class="card" style="margin-top: 2rem;">
            <h3>Daftar Ruangan</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ruangan</th>
                            <th>Gedung</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rooms)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada ruangan</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rooms as $index => $room): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($room['nama_ruangan']); ?></td>
                                    <td><?php echo htmlspecialchars($room['gedung']); ?></td>
                                    <td><?php echo htmlspecialchars($room['deskripsi'] ?? '-'); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-secondary" onclick="editRoom(<?php echo htmlspecialchars(json_encode($room)); ?>)">Edit</button>
                                        <form method="POST" action="<?php echo Config::url('page=admin_rooms'); ?>" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $room['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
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

<!-- Modal Edit -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h3>Edit Ruangan</h3>
        <form method="POST" action="<?php echo Config::url('page=admin_rooms'); ?>" class="form">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label for="edit_nama_ruangan">Nama Ruangan *</label>
                <input type="text" id="edit_nama_ruangan" name="nama_ruangan" required>
            </div>
            <div class="form-group">
                <label for="edit_gedung">Gedung *</label>
                <input type="text" id="edit_gedung" name="gedung" required>
            </div>
            <div class="form-group">
                <label for="edit_deskripsi">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Ruangan</button>
            <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
        </form>
    </div>
</div>

<script>
function editRoom(room) {
    document.getElementById('edit_id').value = room.id;
    document.getElementById('edit_nama_ruangan').value = room.nama_ruangan;
    document.getElementById('edit_gedung').value = room.gedung;
    document.getElementById('edit_deskripsi').value = room.deskripsi || '';
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

