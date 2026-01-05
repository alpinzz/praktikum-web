<?php
require_once __DIR__ . '/../config/database.php';

class RoomController {
    public function index() {
        global $conn;
        $rooms = [];
        $roomQuery = mysqli_query($conn, "SELECT id, nama_ruangan, gedung, status FROM rooms ORDER BY nama_ruangan ASC");
        if ($roomQuery) {
            while ($room = mysqli_fetch_assoc($roomQuery)) {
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
                $row = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);

                $room['status'] = ($row['total'] ?? 0) > 0 ? 'Dipakai' : 'Tersedia';
                $rooms[] = $room;
            }
        }
        
        require_once __DIR__ . '/../views/rooms/index.php';
    }

    public function checkAvailability() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tanggal = $_POST['tanggal'] ?? '';
            $jam_mulai = $_POST['jam_mulai'] ?? '';
            $jam_selesai = $_POST['jam_selesai'] ?? '';

            global $conn;
            $rooms = [];
            $roomQuery = mysqli_query($conn, "SELECT id, nama_ruangan, gedung, status FROM rooms ORDER BY nama_ruangan ASC");
            if ($roomQuery) {
                while ($room = mysqli_fetch_assoc($roomQuery)) {
                    $rooms[] = $room;
                }
            }
            
            $results = [];
            foreach ($rooms as $room) {
                $isMarkedBusy = ($room['status'] ?? 'Tersedia') === 'Dipakai';

                if (!$isMarkedBusy) {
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
                    mysqli_stmt_bind_param($stmt, 'isssssss', $room['id'], $tanggal, $jam_mulai, $jam_mulai, $jam_selesai, $jam_selesai, $jam_mulai, $jam_selesai);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    $row = mysqli_fetch_assoc($result);
                    mysqli_stmt_close($stmt);
                    $isMarkedBusy = ($row['total'] ?? 0) > 0;
                }

                $results[] = [
                    'id' => $room['id'],
                    'nama_ruangan' => $room['nama_ruangan'],
                    'gedung' => $room['gedung'],
                    'status' => $isMarkedBusy ? 'Dipakai' : 'Tersedia'
                ];
            }
            
            $_SESSION['availability_results'] = $results;
            $_SESSION['check_date'] = $tanggal;
            $_SESSION['check_time_start'] = $jam_mulai;
            $_SESSION['check_time_end'] = $jam_selesai;
            
            header('Location: /sibora/daftar_ruangan.php');
            exit;
        }
    }
}
?>

