<?php
// book.php
require_once 'config.php';

$roomId = $_GET['room_id'] ?? null;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentName = $_POST['student_name'] ?? '';
    $nim = $_POST['nim'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $date = $_POST['date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $roomId = $_POST['room_id'] ?? null;

    if (empty($studentName) || empty($nim) || empty($purpose) || empty($date) || empty($startTime) || empty($endTime) || empty($roomId)) {
        $error = 'All fields are required';
    } else {
        // Check for time conflicts
        $stmt = $conn->prepare("
            SELECT id FROM bookings 
            WHERE room_id = ? 
            AND date = ? 
            AND (
                (start_time <= ? AND end_time > ?) OR 
                (start_time < ? AND end_time >= ?) OR 
                (start_time >= ? AND end_time <= ?)
            )
            AND status != 'rejected'
        ");
        
        $stmt->bind_param(
            'isssssss', 
            $roomId, 
            $date, 
            $startTime, $startTime, 
            $endTime, $endTime, 
            $startTime, $endTime
        );
        
        $stmt->execute();
        $conflict = $stmt->get_result()->fetch_assoc();
        
        if ($conflict) {
            $error = 'The selected time slot is not available. Please choose another time.';
        } else {
            $stmt = $conn->prepare("
                INSERT INTO bookings 
                (student_name, nim, room_id, purpose, date, start_time, end_time, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
            ");
            
            $stmt->bind_param(
                'ssissss', 
                $studentName, 
                $nim, 
                $roomId, 
                $purpose, 
                $date, 
                $startTime, 
                $endTime
            );
            
            if ($stmt->execute()) {
                $success = 'Room booking request submitted successfully! It is now pending approval.';
                // Reset form
                $studentName = $nim = $purpose = $date = $startTime = $endTime = '';
                $roomId = null;
            } else {
                $error = 'Error submitting booking. Please try again.';
            }
        }
    }
}

// Get available rooms
$roomsQuery = "SELECT * FROM rooms WHERE status = 'available' ORDER BY room_name";
$roomsResult = $conn->query($roomsQuery);
$rooms = $roomsResult->fetch_all(MYSQLI_ASSOC);

// If a specific room is selected, get its details
$selectedRoom = null;
if ($roomId) {
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->bind_param('i', $roomId);
    $stmt->execute();
    $selectedRoom = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room - Campus Room Booking</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">Campus Room Booking</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="rooms.php">Room List</a></li>
                <li><a href="book.php">Book Room</a></li>
                <li><a href="admin_login.php">Admin Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h1>Book a Room</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="book.php">
            <div class="form-group">
                <label for="student_name">Full Name</label>
                <input type="text" id="student_name" name="student_name" class="form-control" 
                       value="<?php echo isset($studentName) ? htmlspecialchars($studentName) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="nim">NIM (Student ID)</label>
                <input type="text" id="nim" name="nim" class="form-control" 
                       value="<?php echo isset($nim) ? htmlspecialchars($nim) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="room_id">Select Room</label>
                <select id="room_id" name="room_id" class="form-control" required>
                    <option value="">-- Select a Room --</option>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?php echo $room['id']; ?>" 
                            <?php echo ($roomId == $room['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($room['room_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="purpose">Purpose of Booking</label>
                <textarea id="purpose" name="purpose" class="form-control" rows="3" required><?php 
                    echo isset($purpose) ? htmlspecialchars($purpose) : ''; 
                ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="form-control" 
                       min="<?php echo date('Y-m-d'); ?>" 
                       value="<?php echo isset($date) ? $date : ''; ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group" style="flex: 1; margin-right: 10px;">
                    <label for="start_time">Start Time</label>
                    <input type="time" id="start_time" name="start_time" class="form-control" 
                           value="<?php echo isset($startTime) ? $startTime : ''; ?>" required>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label for="end_time">End Time</label>
                    <input type="time" id="end_time" name="end_time" class="form-control" 
                           value="<?php echo isset($endTime) ? $endTime : ''; ?>" required>
                </div>
            </div>
            
            <button type="submit" class="btn">Submit Booking</button>
        </form>
    </div>

    <script>
    // Add client-side validation for time
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        
        // Set min date to today
        dateInput.min = today;
        
        // If selected date is in the past, reset to today
        if (dateInput.value && dateInput.value < today) {
            dateInput.value = today;
        }
        
        // Time validation
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        
        function validateTimes() {
            if (startTimeInput.value && endTimeInput.value) {
                if (startTimeInput.value >= endTimeInput.value) {
                    endTimeInput.setCustomValidity('End time must be after start time');
                } else {
                    endTimeInput.setCustomValidity('');
                }
            }
        }
        
        startTimeInput.addEventListener('change', validateTimes);
        endTimeInput.addEventListener('change', validateTimes);
    });
    </script>
</body>
</html>