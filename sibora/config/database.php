<?php
/**
 * Database connection file.
 * This file creates a reusable mysqli connection that can be
 * included across the project.
 */

$host = 'localhost';
$user = 'root';
$password = ''; // default Laragon password
$database = 'booking_kampus';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Set the connection charset to UTF-8 for consistent encoding.
mysqli_set_charset($conn, 'utf8');
?>
    