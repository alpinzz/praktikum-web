<?php
// admin/rooms.php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../admin_login.php');
    exit;
}

require_once '../includes/db.php';

// Handle room deletion
if (isset($_GET['delete'])) {
    $roomId = $_GET['delete'];
    deleteRoom($roomId);
    header('Location: rooms.php?deleted=1');
    exit;
}

$rooms = getRooms();
$message = '';

if (isset($_GET['deleted'])) {
    $message = '<div class="alert alert-success">Room deleted successfully!</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms - Admin Panel</title>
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
                <li><a href="add_room.php">Add Room</a></li>
                <li><a href="rooms.php" class="active">Room List</a></li>
                <li><a href="bookings.php">Booking List</a></li>
                <li><a href="validate.php">Booking Validation</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h1>Manage Rooms</h1>
                <a href="add_room.php" class="btn">Add New Room</a>
            </div>
            
            <?php echo $message; ?>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Room Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?php echo $room['id']; ?></td>
                            <td><?php echo htmlspecialchars($room['room_name']); ?></td>
                            <td>
                                <span class="status-<?php echo $room['status']; ?>">
                                    <?php echo ucfirst($room['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="btn">Edit</a>
                                <a href="rooms.php?delete=<?php echo $room['id']; ?>" 
                                   class="btn" 
                                   onclick="return confirm('Are you sure you want to delete this room?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>