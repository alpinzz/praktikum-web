<?php

include '../connection/koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'] ?? '';
    $nim = $_POST['nim'] ?? '';
    $ruanganId = $_POST['ruangan'] ?? 0;
    $tanggal = $_POST['tanggal_pinjam'] ?? '';
    $mulai = $_POST['waktu_mulai'] ?? '';
    $selesai = $_POST['waktu_selesai'] ?? '';
    $keperluan = $_POST['keperluan'] ?? '';

    if ($nama && $ruanganId && $tanggal && $mulai && $selesai && $keperluan) {
        $query = "INSERT INTO bookings (nama_peminjam, nim, id_ruangan, tanggal_pinjam, waktu_mulai, waktu_selesai, keperluan, status) VALUES ('$nama', '$nim', $ruanganId, '$tanggal', '$mulai', '$selesai', '$keperluan', 'Menunggu')";

        mysqli_query($db, $query);

        header('Location: ../bookings.php');
    }
}
