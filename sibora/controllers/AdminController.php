<?php
require_once __DIR__ . '/../config/database.php';

class AdminController {
    public function dashboard() {
        $this->ensureAuthenticated();
        $rooms = $this->getRooms();
        $bookings = $this->getBookings();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function manageRooms() {
        $this->ensureAuthenticated();
        header('Location: /sibora/admin/dashboard.php');
        exit;
    }

    public function createRoom() {
        $this->ensureAuthenticated();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $conn;
            $nama = trim($_POST['nama_ruangan'] ?? '');
            $gedung = trim($_POST['gedung'] ?? '');

            if ($nama === '' || $gedung === '') {
                $_SESSION['error'] = 'Nama ruangan dan gedung harus diisi';
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO rooms (nama_ruangan, gedung, status) VALUES (?, ?, 'Tersedia')");
                mysqli_stmt_bind_param($stmt, 'ss', $nama, $gedung);
                $success = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $_SESSION['success'] = $success ? 'Ruangan berhasil ditambahkan' : 'Gagal menambahkan ruangan';
            }

            header('Location: /sibora/admin/dashboard.php');
            exit;
        }
    }

    public function updateRoom() {
        $this->ensureAuthenticated();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $conn;
            $id = (int) ($_POST['id'] ?? 0);
            $nama = trim($_POST['nama_ruangan'] ?? '');
            $gedung = trim($_POST['gedung'] ?? '');

            if ($id <= 0 || $nama === '' || $gedung === '') {
                $_SESSION['error'] = 'Data ruangan tidak lengkap';
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE rooms SET nama_ruangan = ?, gedung = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'ssi', $nama, $gedung, $id);
                $success = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $_SESSION['success'] = $success ? 'Ruangan berhasil diupdate' : 'Gagal mengupdate ruangan';
            }

            header('Location: /sibora/admin/dashboard.php');
            exit;
        }
    }

    public function deleteRoom() {
        $this->ensureAuthenticated();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $conn;
            $id = (int) ($_POST['id'] ?? 0);

            if ($id <= 0) {
                $_SESSION['error'] = 'ID ruangan tidak valid';
            } else {
                $stmt = mysqli_prepare($conn, "DELETE FROM rooms WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'i', $id);
                $success = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $_SESSION['success'] = $success ? 'Ruangan berhasil dihapus' : 'Gagal menghapus ruangan';
            }

            header('Location: /sibora/admin/dashboard.php');
            exit;
        }
    }

    public function manageBookings() {
        $this->ensureAuthenticated();
        $bookings = $this->getBookings();
        require_once __DIR__ . '/../views/admin/bookings.php';
    }

    public function updateBookingStatus() {
        $this->ensureAuthenticated();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $conn;
            $id = (int) ($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';

            $statusDb = null;
            if ($status === 'approved') {
                $statusDb = 'Diterima';
            } elseif ($status === 'rejected') {
                $statusDb = 'Ditolak';
            } else {
                $statusDb = 'Menunggu';
            }

            if ($id <= 0) {
                $_SESSION['error'] = 'Data booking tidak valid';
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'si', $statusDb, $id);
                $success = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $_SESSION['success'] = $success ? 'Status booking berhasil diupdate' : 'Gagal mengupdate status booking';
            }

            header('Location: /sibora/admin/validasi.php');
            exit;
        }
    }

    private function ensureAuthenticated(): void {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: /sibora/login.php');
            exit;
        }
    }

    private function getRooms(): array {
        global $conn;
        $rooms = [];
        $result = mysqli_query($conn, "SELECT id, nama_ruangan, gedung, status FROM rooms ORDER BY nama_ruangan ASC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rooms[] = $row;
            }
        }
        return $rooms;
    }

    private function getBookings(): array {
        global $conn;
        $bookings = [];
        $query = "
            SELECT 
                b.id,
                b.nama_peminjam,
                b.nim,
                r.nama_ruangan,
                r.gedung,
                b.tanggal_pinjam AS tanggal,
                b.waktu_mulai AS jam_mulai,
                b.waktu_selesai AS jam_selesai,
                b.keperluan,
                CASE 
                    WHEN b.status = 'Diterima' THEN 'approved'
                    WHEN b.status = 'Ditolak' THEN 'rejected'
                    ELSE 'pending'
                END AS status
            FROM bookings b
            LEFT JOIN rooms r ON r.id = b.ruangan_id
            ORDER BY b.id DESC
        ";
        $result = mysqli_query($conn, $query);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $bookings[] = $row;
            }
        }
        return $bookings;
    }
}
?>

