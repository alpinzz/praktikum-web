<?php
include '../connection/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

$allowed = ['Menunggu', 'Diterima', 'Ditolak'];
if (!in_array($status, $allowed)) {
    die('Status tidak valid');
}


$data = mysqli_query(
    $db,
    "SELECT id_ruangan FROM bookings WHERE id='$id'"
);
$booking = mysqli_fetch_assoc($data);
$room_id = $booking['id_ruangan'];


$status_room = ($status == 'Diterima') ? 'Dipinjam' : 'Tersedia';


mysqli_query(
    $db,
    "UPDATE bookings SET status='$status' WHERE id='$id'"
);


mysqli_query(
    $db,
    "UPDATE rooms SET status='$status_room' WHERE id='$room_id'"
);

header('Location: ../admin/validasi.php');
