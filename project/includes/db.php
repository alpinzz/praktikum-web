<?php
// includes/db.php
$host = 'localhost';
$dbname = 'room_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function getRooms() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM rooms ORDER BY room_name");
    return $stmt->fetchAll();
}

function getAvailableRooms() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM rooms WHERE status = 'available' ORDER BY room_name");
    return $stmt->fetchAll();
}

function getRoom($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createRoom($roomName) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO rooms (room_name, status) VALUES (?, 'available')");
    return $stmt->execute([$roomName]);
}

function updateRoom($id, $roomName, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE rooms SET room_name = ?, status = ? WHERE id = ?");
    return $stmt->execute([$roomName, $status, $id]);
}

function deleteRoom($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
    return $stmt->execute([$id]);
}

function createBooking($data) {
    global $pdo;
    $sql = "INSERT INTO bookings (student_name, nim, room_id, purpose, date, start_time, end_time) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['student_name'],
        $data['nim'],
        $data['room_id'],
        $data['purpose'],
        $data['date'],
        $data['start_time'],
        $data['end_time']
    ]);
}

function getBookings() {
    global $pdo;
    $sql = "SELECT b.*, r.room_name 
            FROM bookings b 
            JOIN rooms r ON b.room_id = r.id 
            ORDER BY b.date DESC, b.start_time DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function updateBookingStatus($id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}

function validateAdmin($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        return $admin;
    }
    return false;
}