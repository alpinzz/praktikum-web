<?php
// admin/index.php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../admin_login.php');
    exit;
}

require_once '../includes/db.php';

// Get stats
$totalRooms = $pdo->query("SELECT COUNT(*) as count FROM rooms")->fetch()['count'];
$totalBookings = $pdo->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count'];
$pendingBookings = $pdo->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch()['count'];
$availableRooms = $pdo->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'available'")->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Campus Room Booking</title>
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
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="add_room.php">Add Room</a></li>
                <li><a href="rooms.php">Room List</a></li>
                <li><a href="bookings.php">Booking List</a></li>
                <li><a href="validate.php">Booking Validation</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1>Dashboard Overview</h1>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Rooms</h3>
                    <p><?php echo $totalRooms; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Available Rooms</h3>
                    <p><?php echo $availableRooms; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Bookings</h3>
                    <p><?php echo $totalBookings; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Pending Approvals</h3>
                    <p><?php echo $pendingBookings; ?></p>
                </div>
            </div>

            <div class="recent-bookings mt-4">
                <h2>Recent Bookings</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Room</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recentBookings = $pdo->query("
                            SELECT b.*, r.room_name 
                            FROM bookings b 
                            JOIN rooms r ON b.room_id = r.id 
                            ORDER BY b.created_at DESC 
                            LIMIT 5
                        ")->fetchAll();
                        
                        foreach ($recentBookings as $booking):
                        ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['date'])); ?></td>
                            <td><?php echo date('H:i', strtotime($booking['start_time'])) . ' - ' . date('H:i', strtotime($booking['end_time'])); ?></td>
                            <td>
                                <span class="status-<?php echo $booking['status']; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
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