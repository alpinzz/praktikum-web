<?php
require_once __DIR__ . '/../config/database.php';

class BookingController {
    public function index() {
        global $conn;
        $rooms = [];
        $result = mysqli_query($conn, "SELECT id, nama_ruangan FROM rooms ORDER BY nama_ruangan ASC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rooms[] = $row;
            }
        }
        require_once __DIR__ . '/../views/booking/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $conn;
            $nama_peminjam = trim($_POST['nama_peminjam'] ?? '');
            $nim = trim($_POST['nim'] ?? '');
            $room_id = (int) ($_POST['room_id'] ?? 0);
            $tanggal = $_POST['tanggal'] ?? '';
            $jam_mulai = $_POST['jam_mulai'] ?? '';
            $jam_selesai = $_POST['jam_selesai'] ?? '';
            $keperluan = trim($_POST['keperluan'] ?? '');

            $errors = [];

            if ($nama_peminjam === '') {
                $errors[] = 'Nama peminjam harus diisi';
            }
            if ($nim === '') {
                $errors[] = 'NIM harus diisi';
            }
            if ($room_id <= 0) {
                $errors[] = 'Ruangan harus dipilih';
            }
            if ($tanggal === '') {
                $errors[] = 'Tanggal harus diisi';
            }
            if ($jam_mulai === '') {
                $errors[] = 'Jam mulai harus diisi';
            }
            if ($jam_selesai === '') {
                $errors[] = 'Jam selesai harus diisi';
            }
            if ($keperluan === '') {
                $errors[] = 'Keperluan harus diisi';
            }

            if ($jam_mulai !== '' && $jam_selesai !== '' && $jam_mulai >= $jam_selesai) {
                $errors[] = 'Jam mulai harus lebih kecil dari jam selesai';
            }

            if (empty($errors)) {
                $stmt = mysqli_prepare(
                    $conn,
                    "SELECT COUNT(*) AS total FROM bookings
                     WHERE ruangan_id = ?
                       AND tanggal_pinjam = ?
                       AND status = 'Diterima'
                       AND (
                            (waktu_mulai <= ? AND waktu_selesai > ?)
                            OR (waktu_mulai < ? AND waktu_selesai >= ?)
                            OR (? <= waktu_mulai AND ? > waktu_mulai)
                       )"
                );
                mysqli_stmt_bind_param(
                    $stmt,
                    'isssssss',
                    $room_id,
                    $tanggal,
                    $jam_mulai,
                    $jam_mulai,
                    $jam_selesai,
                    $jam_selesai,
                    $jam_mulai,
                    $jam_selesai
                );
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);

                if (($row['total'] ?? 0) > 0) {
                    $errors[] = 'Ruangan sudah terbooking pada waktu tersebut';
                }
            }

            if (!empty($errors)) {
                $_SESSION['booking_errors'] = $errors;
                header('Location: /sibora/booking.php');
                exit;
            }

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO bookings
                    (ruangan_id, nama_peminjam, nim, tanggal_pinjam, waktu_mulai, waktu_selesai, keperluan, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'Menunggu')"
            );
            mysqli_stmt_bind_param(
                $stmt,
                'issssss',
                $room_id,
                $nama_peminjam,
                $nim,
                $tanggal,
                $jam_mulai,
                $jam_selesai,
                $keperluan
            );
            $success = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($success) {
                $_SESSION['booking_success'] = true;
            } else {
                $_SESSION['booking_errors'] = ['Gagal menyimpan booking'];
            }

            header('Location: /sibora/booking.php');
            exit;
        }
    }
}
?>

