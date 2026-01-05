<?php
// admin/add_room.php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../admin_login.php');
    exit;
}

require_once '../includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomName = trim($_POST['room_name'] ?? '');
    $status = $_POST['status'] ?? 'available';
    
    if (empty($roomName)) {
        $message = '<div class="alert alert-danger">Room name is required</div>';
    } else {
        if (createRoom($roomName)) {
            header('Location: rooms.php?added=1');
            exit;
        } else {
            $message = '<div class="alert alert-danger">Error adding room. Please try again.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="add_room.php" class="active">Add Room</a></li>
                <li><a href="rooms.php">Room List</a></li>
                <li><a href="bookings.php">Booking List</a></li>
                <li><a href="validate.php">Booking Validation</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1>Add New Room</h1>
            
            <?php echo $message; ?>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="room_name">Room Name</label>
                        <input type="text" id="room_name" name="room_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="available" selected>Available</option>
                            <option value="booked">Booked</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">Add Room</button>
                    <a href="rooms.php" class="btn" style="background-color: #6c757d;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>